<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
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
    public function store(Request $request)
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

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $order = DB::transaction(function () use (
            $cart,
            $customer,
            $address,
            $validated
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
                    'price'              => $price,
                    'quantity'           => $quantity,
                    'total'              => $lineTotal,
                ];
            }

            $order = Order::create([
                'order_number'    => 'SDH-' . strtoupper(Str::random(10)),
                'customer_id'     => $customer->id,
                'address_id'      => $address->id,
                'subtotal'        => $subtotal,
                'shipping_charge' => 0,
                'discount'        => 0,
                'tax_amount'      => 0,
                'total_amount'    => $subtotal,
                'payment_method'  => $validated['payment_method'],
                'payment_status'  => 'pending',
                'order_status'    => 'pending',
            ]);

            $order->items()->createMany($orderItems);

// Create payment transaction record
            $order->payments()->create([
                'payment_gateway' => $validated['payment_method'],
                'amount'          => $subtotal,
                'currency'        => 'INR',
                'status'          => 'pending',
            ]);

            return $order;
        });

        // Clear cart only for COD at this stage.
        // Online payment cart will be cleared after verified payment.
        if ($validated['payment_method'] === 'cod') {
            session()->forget('cart');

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
}
