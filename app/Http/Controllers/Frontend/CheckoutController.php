<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Display checkout page.
     */
    public function index()
    {
        // Get logged-in customer
        $customer = Auth::guard('customer')->user();

        // Get cart from session
        $cart = session()->get('cart', []);

        // Check whether cart is empty
        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        // Calculate subtotal
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $appliedCoupon = session('applied_coupon');

        $discount = $appliedCoupon['discount'] ?? 0;

        $total = max($subtotal - $discount, 0);

        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();
        // Return checkout view
        return view('frontend.checkout.index', compact(
            'customer',
            'cart',
            'subtotal',
            'addresses',
            'appliedCoupon',
            'discount',
            'total'
        ));
    }

    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'coupon_code' => 'required|string|max:50',
        ]);

        $customer = Auth::guard('customer')->user();

        $code = strtoupper(trim($validated['coupon_code']));

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $coupon = Coupon::where('code', $code)
            ->where('is_active', true)
            ->first();

        if (! $coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }

        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return back()->with('error', 'This coupon is not active yet.');
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return back()->with('error', 'This coupon has expired.');
        }

        if ($subtotal < $coupon->minimum_order_amount) {
            return back()->with(
                'error',
                'Minimum order amount for this coupon is ₹' .
                number_format($coupon->minimum_order_amount, 2)
            );
        }

        if (
            $coupon->usage_limit !== null &&
            $coupon->used_count >= $coupon->usage_limit
        ) {
            return back()->with('error', 'This coupon usage limit has been reached.');
        }

        if ($coupon->per_customer_limit !== null) {
            $customerUsage = $coupon->usages()
                ->where('customer_id', $customer->id)
                ->whereNull('released_at')
                ->count();

            if ($customerUsage >= $coupon->per_customer_limit) {
                return back()->with(
                    'error',
                    'You have already reached the usage limit for this coupon.'
                );
            }
        }

        if ($coupon->discount_type === 'percentage') {
            $discount = ($subtotal * $coupon->discount_value) / 100;

            if ($coupon->maximum_discount_amount !== null) {
                $discount = min(
                    $discount,
                    $coupon->maximum_discount_amount
                );
            }
        } else {
            $discount = $coupon->discount_value;
        }

        $discount = min($discount, $subtotal);
        $discount = round($discount, 2);

        session()->put('applied_coupon', [
            'coupon_id' => $coupon->id,
            'code'      => $coupon->code,
            'discount'  => $discount,
        ]);

        return back()->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');

        return back()->with('success', 'Coupon removed successfully.');
    }
}
