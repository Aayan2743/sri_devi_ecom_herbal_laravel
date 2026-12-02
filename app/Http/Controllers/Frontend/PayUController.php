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

    public function response(Request $request, PayUService $payUService)
    {
        $response = $request->all();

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
                //'customer.orders.confirmation',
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

        if ($isSuccessful) {
            session()->forget('cart');

            return redirect()->route(
                'customer.orders.confirmation',
                $order->order_number
            )->with('success', 'Payment completed successfully.');
        }

        return redirect()->route('checkout.index')
            ->with('error', 'PayU payment failed. Please try again.');
    }

    public function result(string $orderNumber)
    {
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