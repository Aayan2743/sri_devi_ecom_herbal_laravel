
@extends('layouts.frontend')

@section('title', 'Order Confirmation - Sri Devi Herbals')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-12">

    {{-- Success Header --}}
    <div class="text-center mb-10">

        <div class="w-20 h-20 bg-green-100 text-green-700 rounded-full flex items-center justify-center mx-auto text-4xl">
            ✓
        </div>

        <h1 class="text-3xl font-bold text-[#23452F] mt-5">
            Thank You for Your Order!
        </h1>

        <p class="text-gray-500 mt-2">
            Your order has been successfully placed.
        </p>

        <p class="font-semibold text-green-700 mt-3">
            Order Number: {{ $order->order_number }}
        </p>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Order Details --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Products --}}
            <div class="bg-white border rounded-xl p-6">

                <h2 class="text-xl font-semibold mb-5">
                    Ordered Products
                </h2>

                @foreach($order->items as $item)

                    <div class="flex justify-between gap-4 border-b py-4 last:border-0">

                        <div>
                            <h3 class="font-semibold text-gray-800">
                                {{ $item->product_name }}
                            </h3>

                            @if($item->variant_name)
                                <p class="text-sm text-gray-500">
                                    {{ $item->variant_name }}
                                </p>
                            @endif

                            <p class="text-sm text-gray-500 mt-1">
                                Quantity: {{ $item->quantity }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Price: ₹{{ number_format($item->price, 2) }}
                            </p>
                        </div>

                        <div class="font-semibold whitespace-nowrap">
                            ₹{{ number_format($item->total, 2) }}
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Delivery Address --}}
            <div class="bg-white border rounded-xl p-6">

                <h2 class="text-xl font-semibold mb-4">
                    Delivery Address
                </h2>

                <h3 class="font-semibold">
                    {{ $order->address->name }}
                </h3>

                <p class="text-sm text-gray-600 mt-2">
                    {{ $order->address->address_line1 }},
                    {{ $order->address->address_line2 ? $order->address->address_line2 . ', ' : '' }}
                    {{ $order->address->landmark ? $order->address->landmark . ', ' : '' }}
                    {{ $order->address->city }},
                    {{ $order->address->state }} -
                    {{ $order->address->pincode }},
                    {{ $order->address->country }}
                </p>

                <p class="text-sm text-gray-600 mt-2">
                    Mobile: {{ $order->address->mobile }}
                </p>

            </div>

        </div>

        {{-- Order Summary --}}
        <div>

            <div class="bg-gray-50 border rounded-xl p-6">

                <h2 class="text-xl font-semibold mb-5">
                    Order Summary
                </h2>

                <div class="flex justify-between mb-3 text-sm">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($order->subtotal, 2) }}</span>
                </div>

                <div class="flex justify-between mb-3 text-sm">
                    <span>Shipping</span>
                    <span>₹{{ number_format($order->shipping_charge, 2) }}</span>
                </div>

                <div class="flex justify-between mb-3 text-sm">
                    <span>Discount</span>
                    <span>₹{{ number_format($order->discount, 2) }}</span>
                </div>

                <div class="border-t pt-4 mt-4 flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span class="text-[#24583B]">
                        ₹{{ number_format($order->total_amount, 2) }}
                    </span>
                </div>

                <div class="border-t mt-5 pt-5 space-y-3">

                    <div class="flex justify-between text-sm">
                        <span>Payment Method</span>
                        <span class="font-semibold uppercase">
                            {{ $order->payment_method }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span>Payment Status</span>
                        <span class="font-semibold text-orange-600">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span>Order Status</span>
                        <span class="font-semibold">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span>Order Date</span>
                        <span>
                            {{ $order->created_at->format('d M Y') }}
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="text-center mt-10">

        <a href="{{ route('home') }}"
           class="inline-block bg-[#24583B] hover:bg-[#1B432C] text-white px-8 py-3 rounded-lg font-semibold">
            Continue Shopping
        </a>

    </div>

</div>

@endsection
