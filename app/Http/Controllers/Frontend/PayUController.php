<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PayUService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayUController extends Controller
{
    public function pay(string $orderNumber, PayUService $payUService)
    {

        $customer = Auth::guard('customer')->user();

        \Log::info('PAYU BEFORE REDIRECT', [
            'session_id'    => session()->getId(),
            'customer_id'   => Auth::guard('customer')->id(),
            'authenticated' => Auth::guard('customer')->check(),
        ]);

        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where('customer_id', $customer->id)
            ->where('payment_method', 'payu')
            ->where('payment_status', 'pending')
            ->with(['customer', 'address', 'payments'])
            ->firstOrFail();

        $payment = $order->payments()
            ->where('payment_gateway', 'payu')
            ->where('status', 'pending')
            ->firstOrFail();

        // Generate a unique PayU transaction ID.
        $transactionId = 'SDH' . now()->format('ymdHis') . Str::upper(Str::random(4));

        $payment->update([
            'gateway_order_id' => $transactionId,
        ]);

        $params = [
            'key'         => config('services.payu.key'),
            'txnid'       => $transactionId,
            'amount'      => number_format((float) $order->total_amount, 2, '.', ''),
            'productinfo' => 'Sri Devi Herbals Order ' . $order->order_number,
            'firstname'   => $customer->name,
            'email'       => $customer->email,
            'phone'       => $order->address->mobile,

            'surl'        => route('payu.response'),
            'furl'        => route('payu.response'),

            'udf1'        => $order->order_number,
            'udf2'        => (string) $order->id,
            'udf3'        => '',
            'udf4'        => '',
            'udf5'        => '',
        ];

        $params['hash'] = $payUService->generatePaymentHash($params);

        return view('frontend.checkout.payu', [
            'params'     => $params,
            'paymentUrl' => config('services.payu.payment_url'),
        ]);
    }

    public function response_old(Request $request, PayUService $payUService)
    {
        $response = $request->all();

        \Log::info('PAYU CALLBACK SESSION', [
            'session_id'              => session()->getId(),
            'customer_id'             => Auth::guard('customer')->id(),
            'authenticated'           => Auth::guard('customer')->check(),
            'session_cookie_received' => $request->hasCookie(config('session.cookie')),
        ]);

        // dd($response);
        // Verify PayU response hash.
        if (! $payUService->verifyResponseHash($response)) {
            abort(403, 'Invalid PayU payment response.');
        }

        // Verify merchant key.
        if (
            ! hash_equals(
                (string) config('services.payu.key'),
                (string) ($response['key'] ?? '')
            )
        ) {
            abort(403, 'Invalid PayU merchant key.');
        }

        // Find the payment using PayU transaction ID.
        $payment = \App\Models\Payment::query()
            ->where('payment_gateway', 'payu')
            ->where('gateway_order_id', $response['txnid'] ?? '')
            ->with('order')
            ->firstOrFail();

        $order = $payment->order;

        // Verify order reference and amount.
        $expectedAmount = number_format(
            (float) $payment->amount,
            2,
            '.',
            ''
        );

        $receivedAmount = number_format(
            (float) ($response['amount'] ?? 0),
            2,
            '.',
            ''
        );

        if (
            ($response['udf1'] ?? '') !== $order->order_number ||
            $expectedAmount !== $receivedAmount
        ) {
            abort(403, 'Payment details do not match.');
        }

        // Already processed successfully: do not process twice.
        if ($payment->status === 'success') {

            return redirect()->route(
                // 'customer.orders.confirmation',
                'payu.result',
                $order->order_number
            );
        }

        if ($payment->status !== 'pending') {
            return redirect()->route('checkout.index')
                ->with('error', 'This payment has already been processed.');
        }

        $isSuccessful = strtolower($response['status'] ?? '') === 'success';

        DB::transaction(function () use (
            $payment,
            $order,
            $response,
            $isSuccessful
        ) {
            $lockedPayment = \App\Models\Payment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            $lockedOrder = \App\Models\Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($lockedPayment->status !== 'pending') {
                return;
            }

            $lockedPayment->update([
                'status'             => $isSuccessful ? 'success' : 'failed',
                'transaction_id'     => $response['mihpayid'] ?? null,
                'gateway_payment_id' => $response['mihpayid'] ?? null,
                'gateway_response'   => $response,
                'paid_at'            => $isSuccessful ? now() : null,
                'failure_reason'     => $isSuccessful
                    ? null
                    : ($response['error_Message'] ?? 'PayU payment failed.'),
            ]);

            if ($isSuccessful) {
                $lockedOrder->update([
                    'payment_status' => 'paid',
                    'order_status'   => 'confirmed',
                ]);
            }
        });

        $payment->refresh();
        $order->refresh();

        // dd([
        //     'payment_id'                       => $payment->id,
        //     'payment_status_after_transaction' => $payment->status,
        //     'order_payment_status'             => $order->payment_status,
        //     'order_status'                     => $order->order_status,
        // ]);

        if ($isSuccessful) {
            session()->forget('cart');

            return redirect()->route(
                // 'customer.orders.confirmation',
                'payu.result',
                $order->order_number
            )->with('success', 'Payment completed successfully.');
        }

        return redirect()->route('checkout.index')
            ->with('error', 'PayU payment failed. Please try again.');
    }

    public function response(Request $request, PayUService $payUService)
    {
        $response = $request->all();

        \Log::info('PAYU CALLBACK SESSION', [
            'session_id'              => session()->getId(),
            'customer_id'             => Auth::guard('customer')->id(),
            'authenticated'           => Auth::guard('customer')->check(),
            'session_cookie_received' => $request->hasCookie(config('session.cookie')),
        ]);

        // Verify PayU response hash.
        if (! $payUService->verifyResponseHash($response)) {
            abort(403, 'Invalid PayU payment response.');
        }

        // Verify merchant key.
        if (! hash_equals(
            (string) config('services.payu.key'),
            (string) ($response['key'] ?? '')
        )) {
            abort(403, 'Invalid PayU merchant key.');
        }

        // Find payment.
        $payment = \App\Models\Payment::query()
            ->where('payment_gateway', 'payu')
            ->where('gateway_order_id', $response['txnid'] ?? '')
            ->with('order.items')
            ->firstOrFail();

        $order = $payment->order;

        // Verify order reference, order ID and amount.
        $expectedAmount = number_format(
            (float) $payment->amount,
            2,
            '.',
            ''
        );

        $receivedAmount = number_format(
            (float) ($response['amount'] ?? 0),
            2,
            '.',
            ''
        );

        if (
            ($response['udf1'] ?? '') !== $order->order_number ||
            ($response['udf2'] ?? '') !== (string) $order->id ||
            $expectedAmount !== $receivedAmount
        ) {
            abort(403, 'Payment details do not match.');
        }

        $isSuccessful = strtolower($response['status'] ?? '') === 'success';

        // Process payment and database cart atomically.
        $result = DB::transaction(function () use (
            $payment,
            $order,
            $response,
            $isSuccessful
        ) {

            $lockedPayment = \App\Models\Payment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate payment processing.
            if ($lockedPayment->status !== 'pending') {
                return [
                    'processed'  => false,
                    'successful' => $lockedPayment->status === 'success',
                ];
            }

            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPayment->update([
                'status'             => $isSuccessful ? 'success' : 'failed',
                'transaction_id'     => $response['mihpayid'] ?? null,
                'gateway_payment_id' => $response['mihpayid'] ?? null,
                'gateway_response'   => $response,
                'paid_at'            => $isSuccessful ? now() : null,
                'failure_reason'     => $isSuccessful
                    ? null
                    : ($response['error_Message'] ?? 'PayU payment failed.'),
            ]);

            if (! $isSuccessful) {
                return [
                    'processed'  => true,
                    'successful' => false,
                ];
            }

            // Confirm order.
            $lockedOrder->update([
                'payment_status' => 'paid',
                'order_status'   => 'confirmed',
            ]);

            /*
         * Remove only purchased quantities from the customer's
         * persistent database cart.
         *
         * Use order.customer_id because PayU callback may not
         * have an authenticated customer session.
         */
            $databaseCart = \App\Models\Cart::query()
                ->where('customer_id', $lockedOrder->customer_id)
                ->lockForUpdate()
                ->first();

            if ($databaseCart) {

                $orderItems = $lockedOrder->items()->get();

                foreach ($orderItems as $orderItem) {

                    $cartItem = $databaseCart->items()
                        ->where('product_id', $orderItem->product_id)
                        ->where(
                            'product_variant_id',
                            $orderItem->product_variant_id
                        )
                        ->lockForUpdate()
                        ->first();

                    if (! $cartItem) {
                        continue;
                    }

                    $remainingQuantity = $cartItem->quantity
                     - $orderItem->quantity;

                    if ($remainingQuantity <= 0) {
                        $cartItem->delete();
                    } else {
                        $cartItem->update([
                            'quantity' => $remainingQuantity,
                        ]);
                    }
                }
            }

            return [
                'processed'  => true,
                'successful' => true,
            ];
        });

        /*
     * Update session cart only if this callback actually
     * processed the payment and the customer session matches.
     */
        if (
            $result['processed'] &&
            $result['successful'] &&
            Auth::guard('customer')->id() == $order->customer_id
        ) {

            $cart = session()->get('cart', []);

            foreach ($order->items as $orderItem) {

                $key = $orderItem->product_id . '_'
                    . ($orderItem->product_variant_id ?? 'simple');

                if (! isset($cart[$key])) {
                    continue;
                }

                $remainingQuantity = $cart[$key]['quantity']
                 - $orderItem->quantity;

                if ($remainingQuantity <= 0) {
                    unset($cart[$key]);
                } else {
                    $cart[$key]['quantity'] = $remainingQuantity;
                }
            }

            session()->put('cart', $cart);
            session()->forget('applied_coupon');
        }

        // Successful payment, including duplicate successful callbacks.
        if ($result['successful']) {

            return redirect()->route(
                'payu.result',
                $order->order_number
            )->with('success', 'Payment completed successfully.');
        }

        return redirect()
            ->route('checkout.index')
            ->with('error', 'PayU payment failed. Please try again.');
    }

    public function result(string $orderNumber)
    {
        \Log::info('PAYU RESULT SESSION', [
            'session_id'    => session()->getId(),
            'customer_id'   => Auth::guard('customer')->id(),
            'authenticated' => Auth::guard('customer')->check(),
        ]);

        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where('payment_method', 'payu')
            ->with(['items', 'address', 'payments'])
            ->firstOrFail();

        $payment = $order->payments()
            ->where('payment_gateway', 'payu')
            ->latest()
            ->firstOrFail();

        return view('frontend.checkout.payu-result', compact(
            'order',
            'payment'
        ));
    }

}
