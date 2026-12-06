<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CouponUsage;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()
            ->with([
                'customer:id,name,email,mobile',
                'items:id,order_id,product_name,variant_name,quantity,price,total',
                'payments:id,order_id,payment_gateway,transaction_id,amount,status,paid_at',
            ]);

        // Search orders and customer details
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        // Order status filter
        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        // Payment status filter
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Payment method filter
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load([
            'customer',
            'address',
            'items.product',
            'items.variant',
            'payments',

            'shipments' => function ($query) {
                $query->with([
                    'shippingMethod',
                    'histories.changedBy',
                ])->latest('id');
            },
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus_old(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                'in:pending,confirmed,processing,shipped,delivered,cancelled',
            ],
        ]);

        $order->update([
            'order_status' => $validated['order_status'],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Order status updated successfully.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                'in:pending,confirmed,processing,shipped,delivered,cancelled',
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Release coupon usage when the order is cancelled.
            if ($validated['order_status'] === 'cancelled') {

                $couponUsage = CouponUsage::where('order_id', $lockedOrder->id)
                    ->whereNull('released_at')
                    ->lockForUpdate()
                    ->first();

                if ($couponUsage) {

                    $couponUsage->update([
                        'released_at'    => now(),
                        'release_reason' => 'Order cancelled by admin',
                    ]);

                    $coupon = $couponUsage->coupon()
                        ->lockForUpdate()
                        ->first();

                    if ($coupon && $coupon->used_count > 0) {
                        $coupon->decrement('used_count');
                    }
                }
            }

            $lockedOrder->update([
                'order_status' => $validated['order_status'],
            ]);
        });

        return redirect()
            ->back()
            ->with('success', 'Order status updated successfully.');
    }
}
