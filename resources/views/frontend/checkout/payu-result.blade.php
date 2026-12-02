
@extends('layouts.frontend')

@section('title', 'PayU Payment Result | Sri Devi Herbals')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">

    <div class="bg-white rounded-xl shadow p-8 text-center">

        @if($payment->status === 'success')
            <div class="text-green-600 text-5xl mb-4">✓</div>

            <h1 class="text-2xl font-bold text-green-700">
                Payment Successful!
            </h1>

            <p class="mt-3 text-gray-600">
                Your payment has been received successfully.
            </p>
        @else
            <div class="text-red-600 text-5xl mb-4">✕</div>

            <h1 class="text-2xl font-bold text-red-700">
                Payment Not Successful
            </h1>

            <p class="mt-3 text-gray-600">
                Your payment status is {{ $payment->status }}.
            </p>
        @endif

        <div class="mt-8 text-left border rounded-lg p-5 space-y-3">
            <p>
                <strong>Order Number:</strong>
                {{ $order->order_number }}
            </p>

            <p>
                <strong>Amount:</strong>
                ₹{{ number_format((float) $payment->amount, 2) }}
            </p>

            <p>
                <strong>Payment Status:</strong>
                {{ ucfirst($payment->status) }}
            </p>

            <p>
                <strong>Order Status:</strong>
                {{ ucfirst($order->order_status) }}
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="inline-block mt-7 bg-green-700 text-white px-6 py-3 rounded-lg">
            Continue Shopping
        </a>

    </div>
</div>
@endsection
