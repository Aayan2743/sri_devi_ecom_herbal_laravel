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
        $validated = $request->validate([
            'search'         => ['nullable', 'string', 'max:100'],
            'order_status'   => ['nullable', 'string'],
            'payment_status' => ['nullable', 'string'],
            'payment_method' => ['nullable', 'string'],
            'ordered_by'     => ['nullable', 'in:customer,telecaller'],
            'from_date'      => ['nullable', 'date'],
            'to_date'        => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $query = Order::query()
            ->with([
                'customer:id,name,email,mobile',
                'createdByTelecaller:id,name',
                'items:id,order_id,product_name,variant_name,quantity,price,total',
                'payments:id,order_id,payment_gateway,transaction_id,amount,status,paid_at',
            ]);

        // Search
        if (! empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        // Ordered by filter
        if (($validated['ordered_by'] ?? null) === 'customer') {
            $query->whereNull('created_by_telecaller_id');
        } elseif (($validated['ordered_by'] ?? null) === 'telecaller') {
            $query->whereNotNull('created_by_telecaller_id');
        }

        if (! empty($validated['order_status'])) {
            $query->where('order_status', $validated['order_status']);
        }

        if (! empty($validated['payment_status'])) {
            $query->where('payment_status', $validated['payment_status']);
        }

        if (! empty($validated['payment_method'])) {
            $query->where('payment_method', $validated['payment_method']);
        }

        if (! empty($validated['from_date'])) {
            $query->whereDate('created_at', '>=', $validated['from_date']);
        }

        if (! empty($validated['to_date'])) {
            $query->whereDate('created_at', '<=', $validated['to_date']);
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
