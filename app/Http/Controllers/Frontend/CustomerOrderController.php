<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{

    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $orders = $customer->orders()
            ->with([
                'items.product.images',
                'payments',
                'shipments' => function ($query) {
                    $query->with('shippingMethod')
                        ->orderByDesc('id');
                },
            ])
            ->where('payment_status', 'paid')
            ->latest()
            ->paginate(10);

        return view('frontend.account.orders.index', compact('orders'));
    }

    public function tracking(Order $order)
    {
        $customer = Auth::guard('customer')->user();

        // Ensure customers can only view their own orders.
        $order = $customer->orders()
            ->with([
                'items.product',
                'shipments.shippingMethod',
                'shipments.histories.changedBy',
            ])
            ->whereKey($order->id)
            ->firstOrFail();

        $shipments = $order->shipments->sortByDesc('id')->values();

        return view('frontend.account.orders.tracking', compact(
            'order',
            'shipments'
        ));
    }

    public function show(Order $order)
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()
            ->with([
                'address',
                'items.product',
                'items.variant',
                'payments',
                'shipments.shippingMethod',
            ])
            ->whereKey($order->id)
            ->firstOrFail();

        return view('frontend.account.orders.show', compact('order'));
    }

}
