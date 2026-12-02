<?php
namespace App\Services;

use Razorpay\Api\Api;

class RazorpayService
{
    protected Api $api;

    public function __construct()
    {
        $this->api = new Api(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        );
    }

    /**
     * Create Razorpay order.
     */
    public function createOrder($order)
    {
        return $this->api->order->create([
            'receipt'  => $order->order_number,
            'amount'   => (int) round($order->total_amount * 100),
            'currency' => config('services.razorpay.currency', 'INR'),
            'notes'    => [
                'order_number' => $order->order_number,
                'customer_id'  => (string) $order->customer_id,
            ],
        ]);
    }

    /**
     * Verify Razorpay payment signature.
     */
    public function verifyPayment(array $attributes): bool
    {
        $this->api->utility->verifyPaymentSignature($attributes);

        return true;
    }
}
