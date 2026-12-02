<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderConfirmationController extends Controller
{
    /**
     * Display customer order confirmation.
     */
    public function show($orderNumber)
    {
        $customer = Auth::guard('customer')->user();

        // Fetch only the logged-in customer's order
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where('customer_id', $customer->id)
            ->with([
                'items',
                'address',
                'payments',
            ])
            ->firstOrFail();

        return view('frontend.orders.confirmation', compact('order'));
    }
}
