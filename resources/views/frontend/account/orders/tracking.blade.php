
@extends('layouts.customer')

@section('customer-content')

<div class="max-w-5xl mx-auto space-y-5">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Order Tracking</h1>
            <p class="text-sm text-gray-500">
                Order #{{ $order->id }}
            </p>
        </div>

        <a href="{{ route('customer.orders.index') }}"
           class="text-sm text-indigo-600 hover:underline">
            Back to My Orders
        </a>
    </div>

    {{-- Order Information --}}
    <div class="bg-white border rounded-xl p-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Order Date</p>
                <p class="font-semibold">
                    {{ $order->created_at?->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Order Status</p>
                <p class="font-semibold capitalize">
                    {{ str_replace('_', ' ', $order->order_status) }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Payment Status</p>
                <p class="font-semibold capitalize">
                    {{ $order->payment_status }}
                </p>
            </div>

            <div>
                <p class="text-gray-500">Order Amount</p>
                <p class="font-semibold">
                    ₹{{ number_format($order->total_amount, 2) }}
                </p>
            </div>
        </div>
    </div>

    {{-- Shipment Attempts --}}
    @forelse($shipments as $shipment)

        <div class="bg-white border rounded-xl overflow-hidden">

            <div class="p-4 border-b flex flex-wrap justify-between gap-3">
                <div>
                    <h2 class="font-bold text-gray-800">
                        Shipment Attempt #{{ $loop->count - $loop->index }}
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Created {{ $shipment->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>

                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $loop->first ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $loop->first ? 'Latest Shipment' : 'Previous Attempt' }}
                </span>
            </div>

            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm">

                <div>
                    <p class="text-gray-500">Courier Partner</p>
                    <p class="font-semibold">
                        {{ $shipment->courier_name ?? 'Not assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">AWB Number</p>
                    <p class="font-semibold">
                        {{ $shipment->awb_number ?? 'Not generated' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Shipment Status</p>
                    <p class="font-semibold capitalize">
                        {{ str_replace('_', ' ', $shipment->current_status ?? $shipment->status ?? 'Pending') }}
                    </p>
                </div>

                @if($shipment->shipped_at)
                    <div>
                        <p class="text-gray-500">Shipped Date</p>
                        <p class="font-semibold">
                            {{ $shipment->shipped_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @endif

                @if($shipment->delivered_at)
                    <div>
                        <p class="text-gray-500">Delivered Date</p>
                        <p class="font-semibold">
                            {{ $shipment->delivered_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @endif

            </div>

            {{-- Customer-safe shipment history --}}
            @if($shipment->histories->isNotEmpty())
                <details class="border-t group">
                    <summary class="cursor-pointer px-4 py-3 text-sm font-semibold text-indigo-600">
                        View Shipment Updates
                        <span class="float-right group-open:rotate-180">⌄</span>
                    </summary>

                    <div class="px-4 pb-4 space-y-3">
                        @foreach($shipment->histories->sortByDesc('created_at') as $history)
                            <div class="border-l-2 border-indigo-200 pl-3">
                                <p class="text-sm font-medium text-gray-800">
                                    {{ ucwords(str_replace('_', ' ', $history->action)) }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $history->created_at?->format('d M Y, h:i A') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif

        </div>

    @empty

        <div class="bg-white border rounded-xl p-8 text-center">
            <p class="font-semibold text-gray-700">Shipment not created yet</p>
            <p class="text-sm text-gray-500 mt-1">
                Your order is received. Shipping information will appear here once dispatched.
            </p>
        </div>

    @endforelse

</div>

@endsection
