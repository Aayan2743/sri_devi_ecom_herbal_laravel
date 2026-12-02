<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    /**
     * Display customer addresses.
     */
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $addresses = $customer->addresses()
            ->latest()
            ->paginate(10);

        return view('frontend.account.addresses.index', compact('addresses'));
    }

    /**
     * Store a new address.
     */
    public function store(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'mobile'        => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark'      => 'nullable|string|max:255',
            'city'          => 'required|string|max:100',
            'state'         => 'required|string|max:100',
            'pincode'       => 'required|string|max:10',
            'country'       => 'required|string|max:100',
            'address_type'  => 'required|in:home,work,other',
        ]);

        $customer->addresses()->create($validated);

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Address added successfully.');
    }

    /**
     * Update an existing address.
     */
    public function update(Request $request, $id)
    {
        $customer = Auth::guard('customer')->user();

        $address = $customer->addresses()->findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'mobile'        => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'landmark'      => 'nullable|string|max:255',
            'city'          => 'required|string|max:100',
            'state'         => 'required|string|max:100',
            'pincode'       => 'required|string|max:10',
            'country'       => 'required|string|max:100',
            'address_type'  => 'required|in:home,work,other',
        ]);

        $address->update($validated);

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    /**
     * Delete an address.
     */
    public function destroy($id)
    {
        $customer = Auth::guard('customer')->user();

        $address = $customer->addresses()->findOrFail($id);

        $address->delete();

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }

    /**
     * Set default delivery address.
     */
    public function setDefault($id)
    {
        $customer = Auth::guard('customer')->user();

        $address = $customer->addresses()->findOrFail($id);

        DB::transaction(function () use ($customer, $address) {
            $customer->addresses()->update([
                'is_default' => false,
            ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Default address updated successfully.');
    }
}
