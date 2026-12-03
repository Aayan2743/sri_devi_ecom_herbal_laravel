<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::query();

        // Search by coupon name or code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by discount type
        if ($request->filled('discount_type')) {
            $query->where('discount_type', $request->discount_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $coupons = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim($request->code ?? '')),
        ]);

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'code'                    => 'required|string|max:50|unique:coupons,code',
            'description'             => 'nullable|string',
            'discount_type'           => 'required|in:percentage,fixed',
            'discount_value'          => 'required|numeric|min:0.01',
            'minimum_order_amount'    => 'nullable|numeric|min:0',
            'maximum_discount_amount' => 'nullable|numeric|min:0.01',
            'usage_limit'             => 'nullable|integer|min:1',
            'per_customer_limit'      => 'nullable|integer|min:1',
            'starts_at'               => 'nullable|date',
            'expires_at'              => 'nullable|date|after_or_equal:starts_at',
            'is_active'               => 'nullable|boolean',
        ]);

        if (
            $validated['discount_type'] === 'percentage' &&
            $validated['discount_value'] > 100
        ) {
            return back()
                ->withErrors(['discount_value' => 'Percentage cannot exceed 100.'])
                ->withInput();
        }

        if ($validated['discount_type'] === 'fixed') {
            $validated['maximum_discount_amount'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active');

        Coupon::create($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->merge([
            'code' => strtoupper(trim($request->code ?? '')),
        ]);

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'code'                    => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'description'             => 'nullable|string',
            'discount_type'           => 'required|in:percentage,fixed',
            'discount_value'          => 'required|numeric|min:0.01',
            'minimum_order_amount'    => 'nullable|numeric|min:0',
            'maximum_discount_amount' => 'nullable|numeric|min:0.01',
            'usage_limit'             => 'nullable|integer|min:1',
            'per_customer_limit'      => 'nullable|integer|min:1',
            'starts_at'               => 'nullable|date',
            'expires_at'              => 'nullable|date|after_or_equal:starts_at',
            'is_active'               => 'nullable|boolean',
        ]);

        if (
            $validated['discount_type'] === 'percentage' &&
            $validated['discount_value'] > 100
        ) {
            return back()
                ->withErrors(['discount_value' => 'Percentage cannot exceed 100.'])
                ->withInput();
        }

        if ($validated['discount_type'] === 'fixed') {
            $validated['maximum_discount_amount'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active');

        $coupon->update($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }

    public function toggleStatus(Coupon $coupon)
    {
        $coupon->update([
            'is_active' => ! $coupon->is_active,
        ]);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon status updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        if ($coupon->usages()->exists()) {
            return redirect()
                ->route('admin.coupons.index')
                ->with('error', 'This coupon has usage history and cannot be deleted.');
        }

        $coupon->delete();

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }
}
