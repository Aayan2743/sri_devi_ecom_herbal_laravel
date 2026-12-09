<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerCallLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerCallLogController extends Controller
{
    /**
     * Search customer using mobile number.
     */
    public function lookupCustomer(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
        ]);

        $mobile = $this->normalizeMobile($validated['mobile']);

        $customer = Customer::where('mobile', $mobile)
            ->first();

        if (! $customer) {
            return response()->json([
                'success' => true,
                'found'   => false,
                'message' => 'Customer not found. Please register this customer.',
            ]);
        }

        return response()->json([
            'success'  => true,
            'found'    => true,
            'customer' => [
                'id'     => $customer->id,
                'name'   => $customer->name,
                'email'  => $customer->email,
                'mobile' => $customer->mobile,
            ],
        ]);
    }

    /**
     * Register a new customer.
     */
    public function registerCustomer(Request $request)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'email'  => ['nullable', 'email', 'max:255', 'unique:customers,email'],
        ]);

        $mobile = $this->normalizeMobile($validated['mobile']);

        $existingCustomer = Customer::where('mobile', $mobile)->first();

        if ($existingCustomer) {
            return response()->json([
                'success'  => true,
                'created'  => false,
                'message'  => 'Customer already exists.',
                'customer' => [
                    'id'     => $existingCustomer->id,
                    'name'   => $existingCustomer->name,
                    'email'  => $existingCustomer->email,
                    'mobile' => $existingCustomer->mobile,
                ],
            ]);
        }

        try {
            $customer = Customer::create([
                'name'      => $validated['name'],
                'mobile'    => $mobile,
                'email'     => $validated['email'] ?? null,
                'password'  => Str::random(40),
                'is_active' => true,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle a simultaneous registration using the same mobile.
            $customer = Customer::where('mobile', $mobile)->first();

            if (! $customer) {
                throw $e;
            }

            return response()->json([
                'success'  => true,
                'created'  => false,
                'message'  => 'Customer already exists.',
                'customer' => [
                    'id'     => $customer->id,
                    'name'   => $customer->name,
                    'email'  => $customer->email,
                    'mobile' => $customer->mobile,
                ],
            ]);
        }

        return response()->json([
            'success'  => true,
            'created'  => true,
            'message'  => 'Customer registered successfully.',
            'customer' => [
                'id'     => $customer->id,
                'name'   => $customer->name,
                'email'  => $customer->email,
                'mobile' => $customer->mobile,
            ],
        ], 201);
    }

    /**
     * Save call details.
     */
    public function storeCall(Request $request)
    {
        $validated = $request->validate([
            'customer_id'      => [
                'required',
                'integer',
                'exists:customers,id',
            ],
            'call_type'        => [
                'required',
                Rule::in(['outgoing', 'incoming']),
            ],
            'call_status'      => [
                'required',
                Rule::in(['connected', 'busy', 'no_answer']),
            ],
            'lead_source'      => [
                'nullable',
                Rule::in([
                    'cart',
                    'wishlist',
                    'website_enquiry',
                    'existing_customer',
                    'manual',
                ]),
            ],
            'call_outcome'     => [
                'required',
                Rule::in([
                    'interested',
                    'follow_up',
                    'not_interested',
                    'order_ready',
                ]),
            ],
            'remarks'          => ['nullable', 'string', 'max:5000'],
            'next_followup_at' => [
                'nullable',
                'date',
                'after:now',
            ],
        ]);

        if (
            $validated['call_outcome'] === 'follow_up'
            && empty($validated['next_followup_at'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Please select the next follow-up date and time.',
                'errors'  => [
                    'next_followup_at' => [
                        'A follow-up date and time are required.',
                    ],
                ],
            ], 422);
        }

        $telecallerId = Auth::guard('telecaller')->id();

        if (! $telecallerId) {
            return response()->json([
                'success' => false,
                'message' => 'Telecaller authentication required.',
            ], 401);
        }

        $callLog = DB::transaction(function () use ($validated, $telecallerId) {
            return CustomerCallLog::create([
                'customer_id'      => $validated['customer_id'],
                'telecaller_id'    => $telecallerId,
                'call_type'        => $validated['call_type'],
                'call_status'      => $validated['call_status'],
                'lead_source'      => $validated['lead_source'] ?? null,
                'call_outcome'     => $validated['call_outcome'],
                'remarks'          => $validated['remarks'] ?? null,
                'next_followup_at' => $validated['next_followup_at'] ?? null,
                'followup_status'  => ! empty($validated['next_followup_at'])
                    ? 'pending'
                    : 'not_required',
            ]);
        });

        return response()->json([
            'success'     => true,
            'message'     => 'Call details saved successfully.',
            'call_log_id' => $callLog->id,
        ]);
    }

    /**
     * Normalize mobile number formatting.
     */
    private function normalizeMobile(string $mobile): string
    {
        return preg_replace('/[\s()-]/', '', trim($mobile));
    }

    public function index(Request $request)
    {
        $query = CustomerCallLog::query()
            ->with(['customer', 'telecaller']);

        // Search customer name or mobile
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        // Filter by call status
        if ($request->filled('call_status')) {
            $query->where('call_status', $request->call_status);
        }

        // Filter by call outcome
        if ($request->filled('call_outcome')) {
            $query->where('call_outcome', $request->call_outcome);
        }

        // Filter by telecaller
        if ($request->filled('telecaller_id')) {
            $query->where('telecaller_id', $request->telecaller_id);
        }

        // Date filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $callLogs = $query
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $telecallers = \App\Models\Telecaller::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('telecaller.call-records.index', compact(
            'callLogs',
            'telecallers'
        ));
    }

}
