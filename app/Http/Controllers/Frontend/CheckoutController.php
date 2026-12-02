<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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

        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();
        // Return checkout view
        return view('frontend.checkout.index', compact(
            'customer',
            'cart',
            'subtotal',
            'addresses'
        ));
    }
}
