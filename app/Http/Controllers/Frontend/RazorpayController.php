<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\TelecallerCheckout;
use App\Models\TelecallerCheckoutPaymentLink;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class RazorpayController extends Controller
{
    protected RazorpayService $razorpay;

    public function __construct(RazorpayService $razorpay)
    {
        $this->razorpay = $razorpay;
    }

    /**
     * Create Razorpay order.
     */
    public function createOrder(string $orderNumber)
    {
        $customer = Auth::guard('customer')->user();

        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where('customer_id', $customer->id)
            ->where('payment_method', 'razorpay')
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $payment = $order->payments()
            ->where('payment_gateway', 'razorpay')
            ->where('status', 'pending')
            ->latest()
            ->firstOrFail();

        try {
            $razorpayOrder = $this->razorpay->createOrder($order);

            $payment->update([
                'gateway_order_id' => $razorpayOrder['id'],
            ]);

            return response()->json([
                'success'           => true,
                'key'               => config('services.razorpay.key_id'),
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount'            => (int) round($order->total_amount * 100),
                'currency'          => config('services.razorpay.currency', 'INR'),
                'name'              => $customer->name,
                'email'             => $customer->email,
                'mobile'            => $customer->mobile,
                'order_number'      => $order->order_number,
            ]);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to initiate Razorpay payment.',
            ], 500);
        }
    }

/**
 * Verify Razorpay payment.
 */
    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $customer = Auth::guard('customer')->user();

        $payment = Payment::query()
            ->where('gateway_order_id', $validated['razorpay_order_id'])
            ->where('payment_gateway', 'razorpay')
            ->where('status', 'pending')
            ->whereHas('order', function ($query) use ($customer) {
                $query->where('customer_id', $customer->id);
            })
            ->with('order.items')
            ->firstOrFail();

        try {

            // Verify Razorpay signature.
            $this->razorpay->verifyPayment([
                'razorpay_order_id'   => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature'  => $validated['razorpay_signature'],
            ]);

            $order = $payment->order;

            // Process payment and database cart in one transaction.
            $paymentProcessed = DB::transaction(function () use (
                $payment,
                $validated,
                $order
            ) {

                $lockedPayment = Payment::query()
                    ->whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Prevent duplicate payment processing.
                if ($lockedPayment->status !== 'pending') {
                    return false;
                }

                $lockedOrder = Order::query()
                    ->whereKey($lockedPayment->order_id)
                    ->lockForUpdate()
                    ->with('items')
                    ->firstOrFail();

                $lockedPayment->update([
                    'transaction_id'     => $validated['razorpay_payment_id'],
                    'gateway_payment_id' => $validated['razorpay_payment_id'],
                    'status'             => 'success',
                    'paid_at'            => now(),
                ]);

                $lockedOrder->update([
                    'payment_status' => 'paid',
                    'order_status'   => 'confirmed',
                ]);

                // Remove only the quantities purchased.
                $databaseCart = Auth::guard('customer')
                    ->user()
                    ->cart()
                    ->first();

                if ($databaseCart) {

                    foreach ($lockedOrder->items as $orderItem) {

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

                return true;

            });

            // Update session only after successful payment processing.
            if ($paymentProcessed) {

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

            return response()->json([
                'success'      => true,
                'redirect_url' => route(
                    'customer.orders.confirmation',
                    ['orderNumber' => $order->order_number]
                ),
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed. Please contact support if money was deducted.',
            ], 422);
        }
    }

    /**
     * Display Razorpay payment page.
     */
    public function showPaymentPage(string $orderNumber)
    {
        $customer = Auth::guard('customer')->user();

        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where('customer_id', $customer->id)
            ->where('payment_method', 'razorpay')
            ->where('payment_status', 'pending')
            ->with('items')
            ->firstOrFail();

        $payment = $order->payments()
            ->where('payment_gateway', 'razorpay')
            ->where('status', 'pending')
            ->latest()
            ->firstOrFail();

        return view('frontend.checkout.razorpay', compact(
            'customer',
            'order',
            'payment'
        ));
    }

    /**
     * Verify Razorpay payment for a telecaller checkout link.
     */
    public function verifyRazorpayPayment(
        Request $request,
        string $token,
        RazorpayService $razorpay
    ) {
        if (! preg_match('/^[A-Za-z0-9]{64}$/', $token)) {
            abort(404);
        }

        $validated = $request->validate([
            'local_payment_id'    => ['required', 'integer'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_order_id'   => ['required', 'string'],
            'razorpay_signature'  => ['required', 'string'],
        ]);

        try {
            // Find the payment link.
            $paymentLink = TelecallerCheckoutPaymentLink::query()
                ->where('token_hash', hash('sha256', $token))
                ->firstOrFail();

            // Find the payment created for this exact link.
            $payment = Payment::query()
                ->whereKey($validated['local_payment_id'])
                ->where('telecaller_checkout_payment_link_id', $paymentLink->id)
                ->where('payment_gateway', 'razorpay')
                ->firstOrFail();

            // Confirm the Razorpay order ID matches our database.
            if (
                $payment->gateway_order_id !==
                $validated['razorpay_order_id']
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Razorpay order.',
                ], 422);
            }

            // Verify Razorpay signature on the server.
            $signatureValid = $razorpay->verifyPayment([
                'razorpay_order_id'   => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature'  => $validated['razorpay_signature'],
            ]);

            if (! $signatureValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment signature verification failed.',
                ], 422);
            }

            // Fetch payment directly from Razorpay.
            $gatewayPayment = $razorpay->fetchPayment(
                $validated['razorpay_payment_id']
            );

            // Confirm payment belongs to the same Razorpay order.
            if (
                $gatewayPayment['order_id'] !== $payment->gateway_order_id
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment order mismatch.',
                ], 422);
            }

            // Confirm exact amount and currency.
            $expectedAmount = (int) round((float) $payment->amount * 100);

            if (
                (int) $gatewayPayment['amount'] !== $expectedAmount ||
                $gatewayPayment['currency'] !== $payment->currency
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount or currency mismatch.',
                ], 422);
            }

            // Only captured payments are accepted.
            if ($gatewayPayment['status'] !== 'captured') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment has not been captured yet.',
                ], 422);
            }

            // Save verified payment safely.
            DB::transaction(function () use (
                $payment,
                $paymentLink,
                $validated,
                $gatewayPayment
            ) {
                $lockedPayment = Payment::query()
                    ->whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedCheckout = TelecallerCheckout::query()
                    ->whereKey($paymentLink->telecaller_checkout_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Prevent a second payment from being applied.
                if ($lockedPayment->status === 'paid') {
                    return;
                }

                if (
                    $lockedCheckout->status !== 'draft' ||
                    $lockedCheckout->order_id
                ) {
                    throw ValidationException::withMessages([
                        'payment' => 'This checkout is no longer payable.',
                    ]);
                }

                $lockedPayment->update([
                    'status'             => 'paid',
                    'gateway_payment_id' => $validated['razorpay_payment_id'],
                    'transaction_id'     => $validated['razorpay_payment_id'],
                    'gateway_response'   => [
                        'payment' => $gatewayPayment->toArray(),
                    ],
                    'paid_at'            => now(),
                ]);

                $paymentLink->update([
                    'status'  => 'used',
                    'used_at' => now(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Payment successfully verified.',
            ]);

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify payment. Please contact support.',
            ], 500);
        }
    }
}
