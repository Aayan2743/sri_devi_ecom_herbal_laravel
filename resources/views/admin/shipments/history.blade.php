
@extends('admin.layouts.app')

@section('title', 'Shipment History')
@section('page-heading', 'Shipment History')

@section('content')

<div class="space-y-6">

    {{-- Back Button --}}
    <div>
        <a href="{{ route('admin.orders.show', $shipment->order_id) }}"
           class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800">
            ← Back to Order
        </a>
    </div>

    {{-- Shipment Details --}}
    <div class="bg-white rounded-xl shadow-sm border p-5">

        <h2 class="text-lg font-semibold text-gray-800 mb-5">
            Shipment Details
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <div>
                <p class="text-sm text-gray-500">Order Number</p>
                <p class="font-semibold mt-1">
                    {{ $shipment->order->order_number ?? '#'.$shipment->order_id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Customer</p>
                <p class="font-semibold mt-1">
                    {{ $shipment->order->customer->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Courier</p>
                <p class="font-semibold mt-1">
                    {{ $shipment->courier_name ?? $shipment->shippingMethod->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">AWB Number</p>
                <p class="font-semibold mt-1">
                    {{ $shipment->awb_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tracking Number</p>
                <p class="font-semibold mt-1">
                    {{ $shipment->tracking_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Current Status</p>

                <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-medium
                    {{ $shipment->status === 'delivered'
                        ? 'bg-green-100 text-green-700'
                        : ($shipment->status === 'cancelled'
                            ? 'bg-red-100 text-red-700'
                            : 'bg-blue-100 text-blue-700') }}">
                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Shipment History --}}
    <div class="bg-white rounded-xl shadow-sm border p-5">

        <h2 class="text-lg font-semibold text-gray-800 mb-6">
            Complete Shipment History
        </h2>

        @forelse($histories as $history)

            <div class="relative border-l-2 border-gray-200 ml-2 pl-6 pb-8 last:pb-0">

                <div class="absolute w-3 h-3 bg-blue-600 rounded-full -left-[7px] top-1"></div>

                <div class="flex flex-wrap items-center justify-between gap-2">

                    <h3 class="font-semibold text-gray-800">
                        {{ ucfirst(str_replace('_', ' ', $history->action)) }}
                    </h3>

                    <span class="text-xs text-gray-500">
                        {{ $history->created_at->format('d M Y, h:i A') }}
                    </span>

                </div>

                @if($history->old_value || $history->new_value)
                    <p class="text-sm text-gray-600 mt-2">
                        {{ $history->old_value ?? '—' }}
                        →
                        {{ $history->new_value ?? '—' }}
                    </p>
                @endif

                @if($history->reason)
                    <div class="mt-3 bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 mb-1">Remarks</p>
                        <p class="text-sm text-gray-700">
                            {{ $history->reason }}
                        </p>
                    </div>
                @endif

                <p class="text-xs text-gray-500 mt-2">
                    Updated by:
                    {{ $history->changedBy?->name ?? 'System / Webhook' }}
                </p>

            </div>

        @empty

            <div class="text-center py-8 text-gray-500">
                No shipment history available yet.
            </div>

        @endforelse

    </div>

</div>

@endsection
