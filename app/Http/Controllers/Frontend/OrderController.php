<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\OrderNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Place a customer order.
     */
    public function store(Request $request, OrderNumberService $orderNumberService)
    {
        $validated = $request->validate([
            'selected_address_id' => 'required|integer|exists:addresses,id',
            'payment_method'      => 'required|in:razorpay,payu,phonepe,cod',
        ]);

        $customer = Auth::guard('customer')->user();

        // Get selected address belonging to logged-in customer
        $address = $customer->addresses()
            ->where('id', $validated['selected_address_id'])
            ->firstOrFail();

        $cart          = session()->get('cart', []);
        $appliedCoupon = session()->get('applied_coupon');
        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $order = DB::transaction(function () use (
            $cart,
            $customer,
            $address,
            $validated,
            $appliedCoupon,
            $orderNumberService
        ) {
            $subtotal   = 0;
            $orderItems = [];

            foreach ($cart as $item) {

                $product = Product::query()
                    ->where('id', $item['product_id'])
                    ->where('is_active', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available.',
                    ]);
                }

                $variant = null;

                if ($product->product_type === 'variable') {

                    $variant = ProductVariant::query()
                        ->where('id', $item['variant_id'])
                        ->where('product_id', $product->id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->first();

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            'cart' => 'A selected product variation is no longer available.',
                        ]);
                    }

                    if ($variant->manage_stock &&
                        $variant->stock_quantity < $item['quantity']) {
                        throw ValidationException::withMessages([
                            'cart' => 'Insufficient stock for ' . $product->name,
                        ]);
                    }

                    $price = $variant->sale_price > 0 &&
                    $variant->sale_price < $variant->price
                        ? $variant->sale_price
                        : $variant->price;

                    $variantName = $variant->name;
                    $sku         = $variant->sku;

                } else {

                    $variantName = null;
                    $sku         = $product->sku;

                    $price = $product->sale_price > 0 &&
                    $product->sale_price < $product->price
                        ? $product->sale_price
                        : $product->price;
                }

                $quantity = (int) $item['quantity'];

                if ($quantity < 1 || $quantity > 100) {
                    throw ValidationException::withMessages([
                        'cart' => 'Invalid product quantity.',
                    ]);
                }

                $lineTotal = $price * $quantity;
                $subtotal  += $lineTotal;

                $orderItems[] = [
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'variant_name'       => $variantName,
                    'sku'                => $sku,
                    'hsn_code'           => $product->hsn_code,
                    'price'              => $price,
                    'quantity'           => $quantity,
                    'total'              => $lineTotal,
                ];
            }

            $coupon   = null;
            $discount = 0;

            if ($appliedCoupon) {

                $coupon = Coupon::where('id', $appliedCoupon['coupon_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $coupon ||
                    ! $coupon->is_active ||
                    ($coupon->starts_at && $coupon->starts_at->isFuture()) ||
                    ($coupon->expires_at && $coupon->expires_at->isPast())
                ) {
                    throw ValidationException::withMessages([
                        'coupon' => 'This coupon is no longer available.',
                    ]);
                }

                if ($subtotal < $coupon->minimum_order_amount) {
                    throw ValidationException::withMessages([
                        'coupon' => 'Minimum order amount for this coupon is not reached.',
                    ]);
                }

                if (
                    $coupon->usage_limit !== null &&
                    $coupon->used_count >= $coupon->usage_limit
                ) {
                    throw ValidationException::withMessages([
                        'coupon' => 'This coupon usage limit has been reached.',
                    ]);
                }

                if ($coupon->per_customer_limit !== null) {

                    $customerUsage = $coupon->usages()
                        ->where('customer_id', $customer->id)
                        ->whereNull('released_at')
                        ->count();

                    if ($customerUsage >= $coupon->per_customer_limit) {
                        throw ValidationException::withMessages([
                            'coupon' => 'You have reached the usage limit for this coupon.',
                        ]);
                    }
                }

                if ($coupon->discount_type === 'percentage') {

                    $discount = ($subtotal * $coupon->discount_value) / 100;

                    if ($coupon->maximum_discount_amount !== null) {
                        $discount = min($discount, $coupon->maximum_discount_amount);
                    }

                } else {
                    $discount = $coupon->discount_value;
                }

                $discount = round(min($discount, $subtotal), 2);
            }

            $total = max($subtotal - $discount, 0);

            $order = Order::create([
                'order_number'    => 'TEMP-' . Str::uuid(),
                'customer_id'     => $customer->id,
                'address_id'      => $address->id,
                'subtotal'        => $subtotal,
                'shipping_charge' => 0,
                'discount'        => $discount,
                'tax_amount'      => 0,
                'total_amount'    => $total,
                'payment_method'  => $validated['payment_method'],
                'payment_status'  => 'pending',
                'order_status'    => 'pending',
            ]);

            $order->update([
                'order_number' => $orderNumberService->generate('customer', $order->id),
            ]);

            // Validate and calculate coupon discount

            $order->items()->createMany($orderItems);
            if ($coupon && $discount > 0) {

                CouponUsage::create([
                    'coupon_id'       => $coupon->id,
                    'customer_id'     => $customer->id,
                    'order_id'        => $order->id,
                    'discount_amount' => $discount,
                ]);

                $coupon->increment('used_count');
            }

// Create payment transaction record
            $order->payments()->create([
                'payment_gateway' => $validated['payment_method'],
                'amount'          => $total,
                'currency'        => 'INR',
                'status'          => 'pending',
            ]);

            return $order;
        });

        // Clear cart only for COD at this stage.
        // Online payment cart will be cleared after verified payment.
        // Clear session and database cart for COD orders.
        if ($validated['payment_method'] === 'cod') {

            DB::transaction(function () use ($customer) {

                $customer->cart()
                    ->first()?->clearCart();

                session()->forget('cart');
                session()->forget('applied_coupon');

            });

            return redirect()->route(
                'customer.orders.confirmation',
                ['orderNumber' => $order->order_number]
            );
        }

        // Online payment gateway integration comes next.
        if ($validated['payment_method'] === 'razorpay') {
            return redirect()->route('razorpay.pay', [
                'orderNumber' => $order->order_number,
            ]);
        }

        if ($validated['payment_method'] === 'payu') {
            return redirect()->route(
                'payu.pay',
                $order->order_number
            );
        }

// PayU and PhonePe integrations will be added next
        return redirect()
            ->route('checkout.index')
            ->with('success', 'Your order has been created. Payment integration is pending.');
    }

    public function tracking(Order $order)
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()
            ->whereKey($order->id)
            ->with([
                'shipments.shippingMethod',
                'shipments.histories',
            ])
            ->firstOrFail();

        $shipments = $order->shipments
            ->sortByDesc('id')
            ->values();

        return view('frontend.account.orders.tracking', compact(
            'order',
            'shipments'
        ));
    }

    public function show(Order $order)
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()
            ->whereKey($order->id)
            ->with([
                'address',
                'items.product',
                'items.variant',
                'payments',
                'shipments.shippingMethod',
            ])
            ->firstOrFail();

        return view('frontend.account.orders.show', compact('order'));
    }
}
