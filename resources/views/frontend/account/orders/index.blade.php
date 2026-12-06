
@extends('layouts.customer')

@section('customer-content')

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-1 h-7 bg-[#24583B] rounded-full"></span>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#23452F]">
                    My Orders
                </h1>
            </div>

            <p class="text-sm text-gray-500 ml-3">
                View and track all your purchases.
            </p>
        </div>

        <a href="{{ route('customer.profile') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#24583B] text-[#24583B] text-sm font-semibold hover:bg-green-50 transition">

            <i class="fa-solid fa-arrow-left text-xs"></i>
            Back to Dashboard

        </a>

    </div>


    {{-- Orders List --}}
    @if($orders->count() > 0)

        <div class="space-y-4">

            @foreach($orders as $order)

                @php

                    $orderStatusColors = [
                        'pending' => 'bg-yellow-50 text-yellow-700',
                        'confirmed' => 'bg-blue-50 text-blue-700',
                        'processing' => 'bg-indigo-50 text-indigo-700',
                        'shipped' => 'bg-purple-50 text-purple-700',
                        'delivered' => 'bg-green-50 text-green-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                        'shipping_cancelled' => 'bg-red-50 text-red-700',
                    ];

                    $paymentStatusColors = [
                        'pending' => 'bg-yellow-50 text-yellow-700',
                        'paid' => 'bg-green-50 text-green-700',
                        'failed' => 'bg-red-50 text-red-700',
                        'refunded' => 'bg-gray-100 text-gray-700',
                    ];

                    $orderStatus = strtolower($order->order_status);
                    $paymentStatus = strtolower($order->payment_status);

                    // Latest shipment is loaded first by the controller.
                    $latestShipment = $order->shipments->first();

                    $shipmentStatus = strtolower(
                        $latestShipment?->current_status
                        ?? $latestShipment?->status
                        ?? 'not shipped'
                    );

                    $shipmentStatusColors = [
                        'pending' => 'bg-yellow-50 text-yellow-700',
                        'assigned' => 'bg-blue-50 text-blue-700',
                        'shipped' => 'bg-purple-50 text-purple-700',
                        'in transit' => 'bg-indigo-50 text-indigo-700',
                        'delivered' => 'bg-green-50 text-green-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                        'cancel_unknown' => 'bg-orange-50 text-orange-700',
                    ];

                @endphp


                <div class="border border-gray-200 rounded-xl overflow-hidden bg-white hover:shadow-sm transition">

                    {{-- Accordion Header --}}
                    <details class="group" {{ $loop->first ? 'open' : '' }}>

                        <summary class="list-none cursor-pointer px-4 sm:px-5 py-4 bg-gray-50 hover:bg-gray-100 transition">

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs text-gray-500 mb-1">
                                        Order Number
                                    </p>

                                    <h3 class="font-bold text-[#23452F] break-all">
                                        {{ $order->order_number }}
                                    </h3>

                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                        ·
                                        {{ $order->items->sum('quantity') }} Items
                                    </p>

                                </div>


                                <div class="flex items-center gap-2 shrink-0">

                                    <span class="hidden sm:inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $orderStatusColors[$orderStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                    </span>

                                    <i class="fa-solid fa-chevron-down text-gray-500 transition-transform group-open:rotate-180"></i>

                                </div>

                            </div>

                        </summary>


                        {{-- Accordion Body --}}
                        <div class="p-4 sm:p-5 border-t border-gray-200">


                            {{-- Order Status --}}
                            <div class="flex flex-wrap items-center gap-2 mb-5">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $orderStatusColors[$orderStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                    Order: {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $paymentStatusColors[$paymentStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                    Payment: {{ ucfirst($paymentStatus) }}
                                </span>

                            </div>


                            {{-- Products --}}
                            <div>

                                <div class="flex items-center justify-between mb-3">

                                    <h4 class="font-semibold text-gray-800 text-sm">
                                        Products ({{ $order->items->count() }})
                                    </h4>

                                    <span class="text-xs text-gray-500">
                                        {{ $order->items->sum('quantity') }} Total Units
                                    </span>

                                </div>


                                <div class="overflow-x-auto border border-gray-100 rounded-lg">

                                    <table class="w-full text-sm">

                                        <thead class="bg-gray-50 text-gray-500">

                                            <tr>
                                                <th class="text-left p-3 font-medium">
                                                    Product
                                                </th>

                                                <th class="text-center p-3 font-medium">
                                                    Qty
                                                </th>

                                                <th class="text-right p-3 font-medium">
                                                    Amount
                                                </th>
                                            </tr>

                                        </thead>


                                        {{-- First product visible by default --}}
                                        <tbody>

                                            @foreach($order->items->take(1) as $item)

                                                <tr class="border-t">

                                                    <td class="p-3">

                                                        <div class="flex items-center gap-3">

                                                            <img
                                                                src="{{ $item->product?->image
                                                                    ? asset('storage/'.$item->product->image)
                                                                    : asset('images/no-image.png') }}"
                                                                alt="{{ $item->product_name }}"
                                                                class="w-12 h-12 rounded-lg object-cover border border-gray-200"
                                                            >

                                                            <div>

                                                                <p class="font-medium text-gray-800">
                                                                    {{ $item->product_name }}
                                                                </p>

                                                                @if($item->variant_name)

                                                                    <p class="text-xs text-gray-500 mt-1">
                                                                        {{ $item->variant_name }}
                                                                    </p>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </td>


                                                    <td class="text-center p-3 text-gray-700">
                                                        {{ $item->quantity }}
                                                    </td>


                                                    <td class="text-right p-3 font-semibold text-gray-800 whitespace-nowrap">
                                                        ₹{{ number_format((float) $item->total, 2) }}
                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>


                                        {{-- Remaining products accordion --}}
                                        @if($order->items->count() > 1)

                                            <tbody>

                                                <tr>

                                                    <td colspan="3" class="p-0">

                                                        <details class="group/products">

                                                            <summary class="list-none cursor-pointer text-center py-3 text-sm font-semibold text-[#24583B] hover:bg-green-50 transition">

                                                                <span class="group-open/products:hidden">
                                                                    Show {{ $order->items->count() - 1 }} More Products
                                                                    <i class="fa-solid fa-chevron-down ml-1"></i>
                                                                </span>

                                                                <span class="hidden group-open/products:inline">
                                                                    Show Less
                                                                    <i class="fa-solid fa-chevron-up ml-1"></i>
                                                                </span>

                                                            </summary>


                                                            <table class="w-full text-sm">

                                                                <tbody>

                                                                    @foreach($order->items->skip(1) as $item)

                                                                        <tr class="border-t">

                                                                            <td class="p-3">

                                                                                <div class="flex items-center gap-3">

                                                                                    <img
                                                                                        src="{{ $item->product?->image
                                                                                            ? asset('storage/'.$item->product->image)
                                                                                            : asset('images/no-image.png') }}"
                                                                                        alt="{{ $item->product_name }}"
                                                                                        class="w-12 h-12 rounded-lg object-cover border border-gray-200"
                                                                                    >

                                                                                    <div>

                                                                                        <p class="font-medium text-gray-800">
                                                                                            {{ $item->product_name }}
                                                                                        </p>

                                                                                        @if($item->variant_name)

                                                                                            <p class="text-xs text-gray-500 mt-1">
                                                                                                {{ $item->variant_name }}
                                                                                            </p>

                                                                                        @endif

                                                                                    </div>

                                                                                </div>

                                                                            </td>


                                                                            <td class="text-center p-3 text-gray-700">
                                                                                {{ $item->quantity }}
                                                                            </td>


                                                                            <td class="text-right p-3 font-semibold text-gray-800 whitespace-nowrap">
                                                                                ₹{{ number_format((float) $item->total, 2) }}
                                                                            </td>

                                                                        </tr>

                                                                    @endforeach

                                                                </tbody>

                                                            </table>

                                                        </details>

                                                    </td>

                                                </tr>

                                            </tbody>

                                        @endif

                                    </table>

                                </div>

                            </div>


                            {{-- Shipping Details --}}
                            @if($latestShipment)

                                <div class="mt-5 pt-4 border-t border-gray-100">

                                    <h4 class="font-semibold text-gray-800 text-sm mb-3">
                                        <i class="fa-solid fa-truck-fast text-[#24583B] mr-2"></i>
                                        Latest Shipping Details
                                    </h4>


                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-gray-50 rounded-lg p-3">


                                        <div>

                                            <p class="text-xs text-gray-500 mb-1">
                                                Courier Partner
                                            </p>

                                            <p class="text-sm font-semibold text-gray-800">
                                                {{ $latestShipment->courier_name ?? 'Not assigned' }}
                                            </p>

                                        </div>


                                        <div>

                                            <p class="text-xs text-gray-500 mb-1">
                                                AWB Number
                                            </p>

                                            <p class="text-sm font-semibold text-gray-800 break-all">
                                                {{ $latestShipment->awb_number ?? 'Not generated' }}
                                            </p>

                                        </div>


                                        <div>

                                            <p class="text-xs text-gray-500 mb-1">
                                                Shipment Status
                                            </p>

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $shipmentStatusColors[$shipmentStatus] ?? 'bg-gray-100 text-gray-700' }}">

                                                {{ ucfirst(str_replace('_', ' ', $shipmentStatus)) }}

                                            </span>

                                        </div>


                                    </div>


                                    {{-- Tracking Button --}}
                                    <div class="mt-3">

                                        <a href="{{ route('customer.orders.tracking', $order->id) }}"
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#24583B] text-white text-sm font-semibold hover:bg-[#193E29] transition">

                                            <i class="fa-solid fa-location-dot"></i>
                                            Track Order

                                        </a>

                                    </div>

                                </div>

                            @endif


                            {{-- Order Footer --}}
                            <div class="mt-5 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Total Order Amount
                                    </p>

                                    <p class="text-xl font-bold text-[#24583B]">
                                        ₹{{ number_format((float) $order->total_amount, 2) }}
                                    </p>

                                </div>

                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#24583B] text-[#24583B] text-sm font-semibold hover:bg-green-50 transition">

                                    View Order Details
                                    <i class="fa-solid fa-arrow-right text-xs"></i>

                                </a>

                            </div>


                        </div>

                    </details>

                </div>

            @endforeach

        </div>


        {{-- Pagination --}}
        <div class="mt-6">
            {{ $orders->links() }}
        </div>


    @else


        {{-- Empty Orders --}}
        <div class="border border-dashed border-gray-300 rounded-xl py-14 px-5 text-center">

            <div class="w-16 h-16 mx-auto rounded-full bg-green-50 text-[#24583B] flex items-center justify-center">

                <i class="fa-solid fa-bag-shopping text-2xl"></i>

            </div>


            <h3 class="text-lg font-bold text-gray-800 mt-5">
                No Orders Yet
            </h3>


            <p class="text-sm text-gray-500 mt-2">
                You haven't placed any orders yet. Start shopping today!
            </p>


            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-lg bg-[#24583B] text-white text-sm font-semibold hover:bg-[#193E29] transition">

                <i class="fa-solid fa-cart-shopping"></i>
                Start Shopping

            </a>

        </div>


    @endif

@endsection
