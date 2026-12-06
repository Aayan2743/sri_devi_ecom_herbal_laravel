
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

            @php
    $apiResponse = $shipment->api_response ?? [];

    $courierName = $shipment->courier_name
        ?? data_get($apiResponse, 'assign_courier.data.courier')
        ?? $shipment->shippingMethod?->name
        ?? '-';

    $awbNumber = $shipment->awb_number
        ?? data_get($apiResponse, 'assign_courier.data.awb_number')
        ?? '-';

    $trackingNumber = $shipment->tracking_number
        ?? $awbNumber;
@endphp

          <div>
    <p class="text-sm text-gray-500">Courier</p>
    <p class="font-semibold mt-1">{{ $courierName }}</p>
</div>

<div>
    <p class="text-sm text-gray-500">AWB Number</p>
    <p class="font-semibold mt-1">{{ $awbNumber }}</p>
</div>

<div>
    <p class="text-sm text-gray-500">Tracking Number</p>
    <p class="font-semibold mt-1">{{ $trackingNumber }}</p>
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
   

<div class="space-y-5">

    <div>
        <h2 class="text-xl font-semibold text-gray-900">
            Complete Shipment History
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Order #{{ $shipment->order_id }}
            · {{ $shipments->count() }} shipment attempts
        </p>
    </div>

    @forelse($shipments as $attempt)

        <div class="border border-gray-200 rounded-xl bg-white shadow-sm overflow-hidden">

            {{-- Accordion Header --}}
            <details class="group" {{ $loop->last ? 'open' : '' }}>

                <summary class="flex flex-wrap items-center justify-between gap-3 p-5 cursor-pointer list-none hover:bg-gray-50">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-semibold">
                            {{ $loop->iteration }}
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Shipment Attempt #{{ $loop->iteration }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $attempt->courier_name ?? 'Courier not assigned' }}
                                @if($attempt->awb_number)
                                    · AWB: {{ $attempt->awb_number }}
                                @endif
                            </p>
                        </div>

                    </div>

                    <div class="flex items-center gap-3">

                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $attempt->status === 'cancelled'
                                ? 'bg-red-100 text-red-700'
                                : ($attempt->status === 'assigned'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $attempt->status)) }}
                        </span>

                        <svg class="w-5 h-5 text-gray-500 transition-transform group-open:rotate-180"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                    </div>

                </summary>

                {{-- Accordion Content --}}
                <div class="border-t border-gray-200 p-5">

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                        <div>
                            <p class="text-xs text-gray-500">Courier Partner</p>
                            <p class="font-medium text-gray-900 mt-1">
                                {{ $attempt->courier_name ?? 'Not assigned' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">AWB Number</p>
                            <p class="font-medium text-gray-900 mt-1">
                                {{ $attempt->awb_number ?? 'Not generated' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Shipmozo Order ID</p>
                            <p class="font-medium text-gray-900 mt-1 break-all">
                                {{ $attempt->external_order_id ?? 'Not pushed' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Reference ID</p>
                            <p class="font-medium text-gray-900 mt-1 break-all">
                                {{ $attempt->external_shipment_id ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Shipping Method</p>
                            <p class="font-medium text-gray-900 mt-1">
                                {{ $attempt->shippingMethod?->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Created At</p>
                            <p class="font-medium text-gray-900 mt-1">
                                {{ $attempt->created_at?->format('d M Y, h:i A') }}
                            </p>
                        </div>

                    </div>

                    @if($attempt->notes)
                        <div class="bg-gray-50 rounded-lg p-4 mt-5">
                            <p class="text-xs text-gray-500 mb-1">
                                Shipment Remarks
                            </p>
                            <p class="text-sm text-gray-800">
                                {{ $attempt->notes }}
                            </p>
                        </div>
                    @endif

                    {{-- Shipment Activity --}}
                    <div class="border-t mt-5 pt-5">

                        <h4 class="font-semibold text-gray-800 mb-5">
                            Shipment Activity
                        </h4>

                        @forelse($attempt->histories->sortBy('created_at') as $history)

                            <div class="relative border-l-2 border-blue-200 ml-2 pl-5 pb-6 last:pb-0">

                                <div class="absolute w-3 h-3 rounded-full bg-blue-600 -left-[7px] top-1"></div>

                                <div class="flex flex-wrap justify-between gap-2">

                                    <strong class="text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $history->action)) }}
                                    </strong>

                                    <span class="text-sm text-gray-500">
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
                                    <div class="bg-gray-50 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-gray-500 mb-1">
                                            Remarks
                                        </p>
                                        <p class="text-sm text-gray-800">
                                            {{ $history->reason }}
                                        </p>
                                    </div>
                                @endif

                                <p class="text-xs text-gray-500 mt-3">
                                    Updated by:
                                    {{ $history->changedBy?->name ?? 'System' }}
                                </p>

                            </div>

                        @empty

                            <p class="text-sm text-gray-500">
                                No activity recorded for this shipment.
                            </p>

                        @endforelse

                    </div>

                </div>

            </details>

        </div>

    @empty

        <div class="text-center py-10 text-gray-500">
            No shipment attempts found.
        </div>

    @endforelse

</div>



</div>

@endsection
