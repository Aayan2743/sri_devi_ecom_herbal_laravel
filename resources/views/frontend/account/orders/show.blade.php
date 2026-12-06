
@extends('layouts.customer')

@section('customer-content')

<div class="max-w-6xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Order Details</h1>
            <p class="text-sm text-gray-500">
                Order #{{ $order->id }}
            </p>
        </div>

        <a href="{{ route('customer.orders.index') }}"
           class="text-sm text-indigo-600 hover:underline">
            Back to My Orders
        </a>
    </div>

    {{-- Order Summary --}}
    <div class="bg-white border rounded-xl p-5">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <div>
                <p class="text-xs text-gray-500">Order Date</p>
                <p class="font-semibold text-sm mt-1">
                    {{ $order->created_at?->format('d M Y, h:i A') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Order Status</p>
                <p class="font-semibold text-sm mt-1 capitalize">
                    {{ str_replace('_', ' ', $order->order_status) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Payment Status</p>
                <p class="font-semibold text-sm mt-1 capitalize">
                    {{ $order->payment_status }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Total Amount</p>
                <p class="font-bold text-sm text-indigo-600 mt-1">
                    ₹{{ number_format($order->total_amount, 2) }}
                </p>
            </div>

        </div>
    </div>

    {{-- Products --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b">
            <h2 class="font-bold text-gray-800">
                Ordered Products ({{ $order->items->count() }})
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="text-left p-3">Product</th>
                        <th class="text-center p-3">SKU</th>
                        <th class="text-center p-3">Price</th>
                        <th class="text-center p-3">Quantity</th>
                        <th class="text-right p-3">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($order->items as $item)
                        <tr>
                            <td class="p-3">
                                <p class="font-semibold text-gray-800">
                                    {{ $item->product_name }}
                                </p>

                                @if($item->variant_name)
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $item->variant_name }}
                                    </p>
                                @endif
                            </td>

                            <td class="p-3 text-center text-gray-600">
                                {{ $item->sku ?? '—' }}
                            </td>

                            <td class="p-3 text-center">
                                ₹{{ number_format($item->price, 2) }}
                            </td>

                            <td class="p-3 text-center">
                                {{ $item->quantity }}
                            </td>

                            <td class="p-3 text-right font-semibold">
                                ₹{{ number_format($item->total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Shipping Address --}}
    @if($order->address)
        <div class="bg-white border rounded-xl p-5">
            <h2 class="font-bold text-gray-800 mb-3">
                Delivery Address
            </h2>

            <div class="text-sm text-gray-600 space-y-1">
                <p class="font-semibold text-gray-800">
                    {{ $order->address->name ?? $order->address->full_name ?? '' }}
                </p>

                <p>
                    {{ $order->address->address_line1 ?? '' }}
                    {{ $order->address->address_line2 ?? '' }}
                </p>

                <p>
                    {{ $order->address->city ?? '' }},
                    {{ $order->address->state ?? '' }}
                    - {{ $order->address->pincode ?? '' }}
                </p>

                <p>
                    {{ $order->address->phone ?? '' }}
                </p>
            </div>
        </div>
    @endif

    {{-- Latest Shipment --}}
    @php
        $latestShipment = $order->shipments->sortByDesc('id')->first();
    @endphp

    <div class="bg-white border rounded-xl p-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-bold text-gray-800">Shipping Details</h2>

            <a href="{{ route('customer.orders.tracking', $order->id) }}"
               class="text-sm text-indigo-600 hover:underline">
                View Tracking History
            </a>
        </div>

        @if($latestShipment)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 text-sm">

                <div>
                    <p class="text-gray-500">Courier Partner</p>
                    <p class="font-semibold mt-1">
                        {{ $latestShipment->courier_name ?? 'Not assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">AWB Number</p>
                    <p class="font-semibold mt-1">
                        {{ $latestShipment->awb_number ?? 'Not generated' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Shipment Status</p>
                    <p class="font-semibold capitalize mt-1">
                        {{ str_replace('_', ' ', $latestShipment->current_status ?? $latestShipment->status ?? 'Pending') }}
                    </p>
                </div>

            </div>
        @else
            <p class="text-sm text-gray-500 mt-4">
                Shipping information is not available yet.
            </p>
        @endif
    </div>

    {{-- Payment Details --}}
    <div class="bg-white border rounded-xl p-5">
        <h2 class="font-bold text-gray-800 mb-3">Payment Details</h2>

        @forelse($order->payments as $payment)
            <div class="flex justify-between gap-3 text-sm py-2 border-b last:border-0">
                <div>
                    <p class="font-medium text-gray-700">
                        {{ $payment->payment_method ?? 'Payment' }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ $payment->transaction_id ?? '' }}
                    </p>
                </div>

                <p class="font-semibold">
                    ₹{{ number_format($payment->amount ?? 0, 2) }}
                </p>
            </div>
        @empty
            <p class="text-sm text-gray-500">No payment details available.</p>
        @endforelse
    </div>

</div>

@endsection
