
{{-- @extends('frontend.layouts.app') --}}
@extends('layouts.frontend')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg p-8 text-center">

        <div class="text-green-600 text-6xl mb-4">✓</div>

        <h1 class="text-2xl font-bold text-gray-900">
            Payment Successful!
        </h1>

        <p class="text-gray-600 mt-3">
            Thank you. Your order has been placed successfully.
        </p>

        <div class="bg-gray-50 rounded-xl p-4 mt-6 text-left">
            <p class="text-sm text-gray-500">Order Number</p>
            <p class="font-bold text-gray-900">
                {{ $order->order_number }}
            </p>

            <p class="text-sm text-gray-500 mt-4">Order Amount</p>
            <p class="font-bold text-gray-900">
                ₹{{ number_format($order->total_amount, 2) }}
            </p>
        </div>

        <p class="text-sm text-green-700 mt-5">
            Your payment has been confirmed.
        </p>

    </div>
</div>
@endsection
