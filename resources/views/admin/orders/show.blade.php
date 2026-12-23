
@extends('admin.layouts.app')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Order #{{ $order->order_number }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Placed on {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

       <div class="flex items-center gap-2">

@if(
    in_array($order->order_status, ['confirmed', 'processing', 'shipped' ,'pending']) &&
    (
        $order->shipments->isEmpty() ||
        $order->shipments->first()->current_status == 'cancelled'
    )
)
    <button type="button"
        onclick="openShippingModal()"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
        Shipping
    </button>
@endif

   @if($order->order_status === 'shipped' && $order->shipments->isNotEmpty() && $order->shipments->first()->status === 'assigned')
    <button type="button"
        onclick="openCancelShipmentModal()"
        class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
        Cancel Shipment
    </button>
@endif

@if(
    $order->shipments->isNotEmpty() &&
    $order->shipments->first()->shippingMethod?->code === 'manual' &&
    !in_array($order->shipments->first()->status, ['cancelled', 'delivered'])
)
    <button type="button"
        onclick="openManualCancelModal()"
        class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
        Cancel Manual Shipment
    </button>
@endif

    <a href="{{ route('admin.orders.index') }}"
       class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100">
        ← Back to Orders
    </a>

</div>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
        {{ session('success') }}
    </div>
@endif

    {{-- Order and Payment Status --}}
  
{{-- Order, Payment and Shipment Status --}}

{{-- Order, Payment and Shipment Status --}}
<div class="bg-white border rounded-xl p-5">

    {{-- Row 1 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Order Status --}}
        <div>
            <p class="text-sm text-gray-500">Order Status</p>

            <form action="{{ route('admin.orders.update-status', $order->id) }}"
                  method="POST"
                  class="mt-3 flex flex-wrap items-center gap-3">
                @csrf
                @method('PATCH')

                <select name="order_status"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}"
                            @selected($order->order_status === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                    Update
                </button>
            </form>
        </div>

        {{-- Payment Status --}}
        <div>
            <p class="text-sm text-gray-500">Payment Status</p>
            <h3 class="text-lg font-semibold mt-3">
                {{ ucfirst($order->payment_status) }}
            </h3>
        </div>

    </div>

    {{-- Row 2 --}}
    @php
        // $shipment = $order->shipments->first();
        $shipment = $order->shipments->first();
    @endphp

    <div class="border-t mt-5 pt-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <p class="text-sm text-gray-500">Shipment Status</p>

            @if($shipment)
                <p class="font-semibold mt-2">
                    {{ ucfirst(str_replace('_', ' ', $shipment->current_status)) }}
                </p>

                {{-- Courier Partner --}}
<p class="text-sm text-gray-600 mt-2">
    Courier Partner:
    <span class="font-semibold text-gray-800">
        {{ $shipment->courier_name ?? 'Not assigned' }}
    </span>
</p>

                @if($shipment->awb_number)
                    <p class="text-sm text-gray-500 mt-1">
                        AWB: {{ $shipment->awb_number }}
                    </p>
                @endif
            @else
                <p class="text-sm text-gray-400 mt-2">
                    No shipment created yet.
                </p>
            @endif
        </div>

        @if($shipment)
            <a href="{{ route('admin.shipments.history', $shipment->id) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                View History
            </a>
        @endif

        {{-- @if($shipment && $shipment->awb_number)
    <a href="{{ route('admin.shipments.label', $shipment->id) }}"
       target="_blank"
       class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
        <i class="fas fa-print mr-1"></i>
        Print Label
    </a>
@endif --}}


@if(
    $shipment &&
    $shipment->shippingMethod?->code === 'manual' &&
    ($shipment->awb_number || $shipment->tracking_number) &&
    $shipment->status !== 'cancelled'
)
    <a href="{{ route('admin.shipments.label', $shipment->id) }}"
       target="_blank"
       class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
        <i class="fas fa-print mr-1"></i>
        Print Manual Label
    </a>
@endif

    </div>

</div>



    {{-- Customer and Address --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        

        <div class="bg-white border rounded-xl p-5">
            <h3 class="font-semibold text-gray-800 mb-4">
                Customer Information
            </h3>

            <p class="font-medium">
                {{ $order->customer?->name ?? 'Customer unavailable' }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                {{ $order->customer?->email ?? '-' }}
            </p>

            <p class="text-sm text-gray-500 mt-1">
                {{ $order->customer?->mobile ?? '-' }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <h3 class="font-semibold text-gray-800 mb-4">
                Delivery Address
            </h3>

            @if($order->address)
                <p class="font-medium">{{ $order->address->name }}</p>
                <p class="text-sm text-gray-600 mt-2">
                    {{ $order->address->mobile }}
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $order->address->address_line1 }}
                    {{ $order->address->address_line2 }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $order->address->city }},
                    {{ $order->address->state }} -
                    {{ $order->address->pincode }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $order->address->country }}
                </p>
            @else
                <p class="text-sm text-gray-500">
                    Delivery address unavailable.
                </p>
            @endif
        </div>

    </div>

    {{-- Products --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-5 border-b">
            <h3 class="font-semibold text-gray-800">
                Ordered Products
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px]">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 text-left text-xs text-gray-500">Product</th>
                        <th class="p-4 text-left text-xs text-gray-500">SKU</th>
                        <th class="p-4 text-left text-xs text-gray-500">Price</th>
                        <th class="p-4 text-left text-xs text-gray-500">Quantity</th>
                        <th class="p-4 text-right text-xs text-gray-500">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @foreach($order->items as $item)
                        <tr>
                            <td class="p-4">
                                <p class="font-medium text-sm">
                                    {{ $item->product_name }}
                                </p>
                                @if($item->variant_name)
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $item->variant_name }}
                                    </p>
                                @endif
                            </td>

                            <td class="p-4 text-sm text-gray-600">
                                {{ $item->sku ?? '-' }}
                            </td>

                            <td class="p-4 text-sm">
                                ₹{{ number_format((float)$item->price, 2) }}
                            </td>

                            <td class="p-4 text-sm">
                                {{ $item->quantity }}
                            </td>

                            <td class="p-4 text-right font-semibold text-sm">
                                ₹{{ number_format((float)$item->total, 2) }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    </div>

    {{-- Order Summary --}}
    <div class="flex justify-end">
        <div class="bg-white border rounded-xl p-5 w-full md:w-96">

            <h3 class="font-semibold text-gray-800 mb-4">
                Order Summary
            </h3>

            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Subtotal</span>
                <span>₹{{ number_format((float)$order->subtotal, 2) }}</span>
            </div>

            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Shipping</span>
                <span>₹{{ number_format((float)$order->shipping_charge, 2) }}</span>
            </div>

            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Discount</span>
                <span>- ₹{{ number_format((float)$order->discount, 2) }}</span>
            </div>

            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Tax</span>
                <span>₹{{ number_format((float)$order->tax_amount, 2) }}</span>
            </div>

            <div class="border-t pt-4 flex justify-between font-bold">
                <span>Grand Total</span>
                <span class="text-green-700">
                    ₹{{ number_format((float)$order->total_amount, 2) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Payments --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-5 border-b">
            <h3 class="font-semibold text-gray-800">
                Payment Transactions
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 text-left text-xs text-gray-500">Gateway</th>
                        <th class="p-4 text-left text-xs text-gray-500">Transaction ID</th>
                        <th class="p-4 text-left text-xs text-gray-500">Amount</th>
                        <th class="p-4 text-left text-xs text-gray-500">Status</th>
                        <th class="p-4 text-left text-xs text-gray-500">Paid At</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($order->payments as $payment)
                        <tr>
                            <td class="p-4 text-sm">
                                {{ strtoupper($payment->payment_gateway) }}
                            </td>

                            <td class="p-4 text-sm">
                                {{ $payment->transaction_id ?? '-' }}
                            </td>

                            <td class="p-4 text-sm">
                                ₹{{ number_format((float)$payment->amount, 2) }}
                            </td>

                            <td class="p-4 text-sm">
                                {{ ucfirst($payment->status) }} 
                            </td>

                            <td class="p-4 text-sm">
                                {{ $payment->paid_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-gray-500">
                                No payment transactions found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

    {{-- Customer Note --}}
    @if($order->customer_note)
        <div class="bg-white border rounded-xl p-5">
            <h3 class="font-semibold mb-2">Customer Note</h3>
            <p class="text-sm text-gray-600">
                {{ $order->customer_note }}
            </p>
        </div>
    @endif

</div>





<div id="shippingModal"
     class="hidden fixed inset-0 bg-black/50 items-start justify-center z-50 overflow-y-auto p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl max-h-[95vh] overflow-y-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b p-5">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Book Shipping</h2>
                <p class="text-sm text-gray-500">
                    Order #{{ $order->order_number }}
                </p>
            </div>

            <button type="button"
                    onclick="closeShippingModal()"
                    class="text-gray-500 hover:text-gray-800 text-2xl">
                &times;
            </button>
        </div>

        <div class="p-5">

            {{-- Provider Selection --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Select Shipping Provider
                </label>

                <select id="shippingProvider"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                    <option value="shipmozo">Shipmozo</option>
                    <option value="manual">Manual Shipping</option>

                </select>
            </div>

            {{-- SHIPMOZO SECTION --}}
            <div id="shipmozoSection">

                <form id="shippingRateForm">

                    @csrf

                    <h3 class="font-semibold text-gray-800 mb-4">
                        Package Details
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Dead Weight (grams)
                            </label>
                            <input type="number" name="weight_g"
                                   step="0.01" min="0.01" required
                                   placeholder="Example: 500"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Length (cm)
                            </label>
                            <input type="number" name="length_cm"
                                   step="0.01" min="0.01" required
                                   placeholder="Example: 22"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Width (cm)
                            </label>
                            <input type="number" name="width_cm"
                                   step="0.01" min="0.01" required
                                   placeholder="Example: 15"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Height (cm)
                            </label>
                            <input type="number" name="height_cm"
                                   step="0.01" min="0.01" required
                                   placeholder="Example: 10"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Package Type
                            </label>
                            <select name="package_type" required
                                    class="w-full rounded-lg border-gray-300">
                                <option value="SPS">SPS</option>
                                <option value="MPS">MPS</option>
                                <option value="B2B">B2B</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                ROV Type
                            </label>
                            <select name="rov_type" required
                                    class="w-full rounded-lg border-gray-300">
                                <option value="ROV_OWNER">ROV OWNER</option>
                                <option value="ROV_CARRIER">ROV CARRIER</option>
                            </select>
                        </div>

                    </div>

                    <div id="shippingError"
                         class="hidden mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
                    </div>

                    <button type="submit"
                            id="calculateShippingButton"
                            class="mt-5 w-full rounded-lg bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700">
                        Get Shipping Rates
                    </button>

                </form>

                <div id="shippingRates" class="mt-5 space-y-3"></div>

            </div>

            {{-- MANUAL SHIPPING SECTION --}}
            <div id="manualShippingSection" class="hidden">

                <form id="manualShippingForm"
                      action="{{ route('admin.orders.manual-shipping', $order->id) }}"
                      method="POST">

                    @csrf

                    <h3 class="font-semibold text-gray-800 mb-4">
                        Manual Shipping Details
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Courier Name *
                            </label>
                            <input type="text"
                                   name="courier_name"
                                   required
                                   placeholder="Example: DTDC"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Shipping Charge (₹) *
                            </label>
                            <input type="number"
                                   name="shipping_charge"
                                   step="0.01"
                                   min="0"
                                   required
                                   placeholder="Example: 80"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Tracking Number
                            </label>
                            <input type="text"
                                   name="tracking_number"
                                   placeholder="Enter tracking number"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                AWB Number
                            </label>
                            <input type="text"
                                   name="awb_number"
                                   placeholder="Enter AWB number"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium mb-1">
                                Tracking URL
                            </label>
                            <input type="url"
                                   name="tracking_url"
                                   placeholder="https://courier-tracking-url.com"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Shipped Date
                            </label>
                            <input type="datetime-local"
                                   name="shipped_at"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Notes
                            </label>
                            <input type="text"
                                   name="notes"
                                   placeholder="Optional notes"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-6">

                        <button type="button"
                                onclick="closeShippingModal()"
                                class="px-5 py-3 border rounded-lg text-gray-700">
                            Cancel
                        </button>

                        <button type="submit"
                                class="px-5 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
                            Save Manual Shipment
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>





{{-- Cancel Shipment Modal --}}
<div id="cancelShipmentModal"
     class="hidden fixed inset-0 bg-black/50 items-center justify-center z-[60] p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">

        <div class="flex justify-between items-center border-b p-5">
            <h2 class="text-lg font-bold text-gray-800">
                Cancel Shipment
            </h2>

            <button type="button"
                onclick="closeCancelShipmentModal()"
                class="text-2xl text-gray-500">
                &times;
            </button>
        </div>

        <form id="cancelShipmentForm" class="p-5">

            @csrf

            <p class="text-sm text-gray-600 mb-4">
                This will request cancellation of the Shipmozo shipment.
                Your customer's Laravel order will not be cancelled.
            </p>

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Cancellation Remarks <span class="text-red-600">*</span>
            </label>

            <textarea
                name="remarks"
                id="cancellationRemarks"
                rows="4"
                maxlength="1000"
                required
                placeholder="Enter reason for shipment cancellation..."
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>

            <div id="cancelShipmentError"
                 class="hidden mt-3 rounded-lg bg-red-100 p-3 text-sm text-red-700">
            </div>

            <div class="flex justify-end gap-3 mt-5">

                <button type="button"
                    onclick="closeCancelShipmentModal()"
                    class="px-4 py-2 border rounded-lg text-sm">
                    Close
                </button>

                <button type="submit"
                    id="confirmCancelShipmentButton"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                    Confirm Cancellation
                </button>

            </div>

        </form>

    </div>
</div>



{{-- Manual Shipment Cancellation Modal --}}
<div id="manualCancelModal"
     class="hidden fixed inset-0 bg-black/50 items-center justify-center z-[60] p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">

        <div class="flex justify-between items-center border-b p-5">
            <h2 class="text-lg font-bold text-gray-800">
                Cancel Manual Shipment
            </h2>

            <button type="button"
                    onclick="closeManualCancelModal()"
                    class="text-2xl text-gray-500">
                &times;
            </button>
        </div>

        <form action="{{ route('admin.orders.manual-shipping.cancel', $order->id) }}"
              method="POST"
              class="p-5">

            @csrf

            <p class="text-sm text-gray-600 mb-4">
                Are you sure you want to cancel this manual shipment?
                The customer order will not be cancelled.
            </p>

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Cancellation Reason *
            </label>

            <textarea name="remarks"
                      rows="4"
                      maxlength="1000"
                      required
                      placeholder="Enter cancellation reason..."
                      class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>

            <div class="flex justify-end gap-3 mt-5">

                <button type="button"
                        onclick="closeManualCancelModal()"
                        class="px-4 py-2 border rounded-lg text-sm">
                    Close
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                    Confirm Cancellation
                </button>

            </div>

        </form>

    </div>
</div>








<script>


const cancelShipmentUrl = @json(
    route('admin.orders.shipmozo.cancel', $order->id)
);

window.openManualCancelModal = function () {
    const modal = document.getElementById('manualCancelModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeManualCancelModal = function () {
    const modal = document.getElementById('manualCancelModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

window.openCancelShipmentModal = function () {
    const modal = document.getElementById('cancelShipmentModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeCancelShipmentModal = function () {
    const modal = document.getElementById('cancelShipmentModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('cancelShipmentForm');
      const providerSelect = document.getElementById('shippingProvider');
         const manualSection = document.getElementById('manualShippingSection');
             const shipmozoSection = document.getElementById('shipmozoSection');


              if (!providerSelect) return;

    function toggleShippingProvider() {

        const provider = providerSelect.value;

        if (provider === 'manual') {

            shipmozoSection.classList.add('hidden');
            manualSection.classList.remove('hidden');

        } else {

            manualSection.classList.add('hidden');
            shipmozoSection.classList.remove('hidden');

        }
    }

    providerSelect.addEventListener('change', toggleShippingProvider);

    // Default provider
    toggleShippingProvider();

    if (!form) return;

    const button = document.getElementById(
        'confirmCancelShipmentButton'
    );

    const errorBox = document.getElementById(
        'cancelShipmentError'
    );

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (!confirm(
            'Are you sure you want to cancel this Shipmozo shipment?'
        )) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Cancelling...';

        errorBox.classList.add('hidden');
        errorBox.textContent = '';

        try {

            const response = await fetch(cancelShipmentUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Shipment cancellation failed.'
                );
            }

            alert(result.message);

            window.location.reload();

        } catch (error) {

            errorBox.textContent = error.message;
            errorBox.classList.remove('hidden');

            button.disabled = false;
            button.textContent = 'Confirm Cancellation';
        }
    });
});




const shippingRateUrl = @json(route('admin.orders.shipmozo.rates', $order->id));
const shippingPushUrl = @json(route('admin.orders.shipmozo.push', $order->id));
const shippingAssignUrl = @json(route('admin.orders.shipmozo.assign', $order->id));







// Open shipping modal
window.openShippingModal = function () {
    const modal = document.getElementById('shippingModal');

    if (!modal) {
        console.error('Shipping modal not found.');
        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

// Close shipping modal
window.closeShippingModal = function () {
    const modal = document.getElementById('shippingModal');

    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('shippingRateForm');

    if (!form) {
        console.error('Shipping rate form not found.');
        return;
    }

    const button = document.getElementById('calculateShippingButton');
    const errorBox = document.getElementById('shippingError');
    const ratesBox = document.getElementById('shippingRates');

    // Display errors
    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
    }

    // Get shipping rates
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        errorBox.classList.add('hidden');
        errorBox.textContent = '';
        ratesBox.replaceChildren();

        button.disabled = true;
        button.textContent = 'Calculating rates...';

        try {

            const response = await fetch(shippingRateUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to calculate shipping rates.'
                );
            }

            const couriers = result.data;

            const heading = document.createElement('h3');
            heading.className = 'font-semibold text-gray-800 text-lg mb-4';
            heading.textContent = 'Available Courier Rates';

            ratesBox.appendChild(heading);

            if (!Array.isArray(couriers) || couriers.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-sm text-gray-500';
                empty.textContent = 'No courier services available.';
                ratesBox.appendChild(empty);
                return;
            }

            const ratesPerPage = 5;
            let currentPage = 1;

            function renderRatesPage() {

                ratesBox.querySelectorAll(
                    '.courier-card, .courier-pagination'
                ).forEach(element => element.remove());

                const startIndex = (currentPage - 1) * ratesPerPage;

                const pageCouriers = couriers.slice(
                    startIndex,
                    startIndex + ratesPerPage
                );

                pageCouriers.forEach(function (courier) {

                    const card = document.createElement('div');
                    card.className =
                        'courier-card border rounded-lg p-4 hover:border-blue-400';

                    const name = document.createElement('p');
                    name.className = 'font-semibold text-gray-800';
                    name.textContent = courier.name || 'Courier';

                    const price = document.createElement('p');
                    price.className = 'text-xl font-bold text-green-700 mt-2';
                    price.textContent =
                        '₹' + (courier.total_charges ?? '-');

                    const delivery = document.createElement('p');
                    delivery.className = 'text-sm text-gray-500 mt-2';
                    delivery.textContent =
                        'Estimated delivery: ' +
                        (courier.estimated_delivery || 'Not available');

                    const details = document.createElement('p');
                    details.className = 'text-xs text-gray-500 mt-1';
                    details.textContent =
                        'Shipping: ₹' + (courier.shipping_charges ?? '-') +
                        ' | GST: ₹' + (courier.gst ?? '-');

                    const selectButton = document.createElement('button');
                    selectButton.type = 'button';
                    selectButton.textContent = 'Select Courier';
                    selectButton.className =
                        'mt-4 w-full rounded-lg bg-green-600 px-4 py-2 text-white text-sm font-semibold hover:bg-green-700';

                    selectButton.addEventListener('click', async function () {

                        if (!courier.id) {
                            alert('Courier ID is missing in the rate response.');
                            return;
                        }

                        selectButton.disabled = true;

                        try {

                            // Push order to Shipmozo
                            selectButton.textContent = 'Pushing order...';

                            const pushResponse = await fetch(shippingPushUrl, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: new FormData(form)
                            });

                            const pushResult = await pushResponse.json();

                            if (!pushResponse.ok || !pushResult.success) {
                                throw new Error(
                                    pushResult.message ||
                                    'Unable to push order to Shipmozo.'
                                );
                            }

                            if (!pushResult.external_order_id) {
                                throw new Error(
                                    'Shipmozo order ID missing. Verify the order before retrying.'
                                );
                            }

                            // Assign selected courier
                            selectButton.textContent = 'Assigning courier...';

                            const assignData = new FormData(form);
                            assignData.set('courier_id', String(courier.id));

                            const assignResponse = await fetch(shippingAssignUrl, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: assignData
                            });

                            const assignResult = await assignResponse.json();

                            if (!assignResponse.ok || !assignResult.success) {
                                throw new Error(
                                    assignResult.message ||
                                    'Unable to assign courier.'
                                );
                            }

                            selectButton.textContent = 'Courier Assigned';
                            selectButton.classList.remove(
                                'bg-green-600',
                                'hover:bg-green-700'
                            );
                            selectButton.classList.add('bg-gray-500');

                            alert(assignResult.message);

                            console.log(
                                'Shipmozo assignment response:',
                                assignResult.data
                            );

                        } catch (error) {

                            alert(error.message);

                            selectButton.disabled = false;
                            selectButton.textContent = 'Select Courier';
                        }
                    });

                    card.append(
                        name,
                        price,
                        delivery,
                        details,
                        selectButton
                    );

                    ratesBox.appendChild(card);
                });

                const totalPages = Math.ceil(
                    couriers.length / ratesPerPage
                );

                if (totalPages <= 1) return;

                const pagination = document.createElement('div');
                pagination.className =
                    'courier-pagination flex items-center justify-between gap-3 border-t pt-4 mt-4';

                const previous = document.createElement('button');
                previous.type = 'button';
                previous.textContent = 'Previous';
                previous.disabled = currentPage === 1;
                previous.className =
                    'px-4 py-2 border rounded-lg text-sm disabled:opacity-40';

                previous.addEventListener('click', function () {
                    if (currentPage > 1) {
                        currentPage--;
                        renderRatesPage();
                    }
                });

                const pageNumber = document.createElement('span');
                pageNumber.className = 'text-sm font-medium text-gray-600';
                pageNumber.textContent =
                    `Page ${currentPage} of ${totalPages}`;

                const next = document.createElement('button');
                next.type = 'button';
                next.textContent = 'Next';
                next.disabled = currentPage === totalPages;
                next.className =
                    'px-4 py-2 bg-blue-600 text-white rounded-lg text-sm disabled:opacity-40';

                next.addEventListener('click', function () {
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderRatesPage();
                    }
                });

                pagination.append(previous, pageNumber, next);
                ratesBox.appendChild(pagination);
            }

            renderRatesPage();

        } catch (error) {

            showError(error.message);

        } finally {

            button.disabled = false;
            button.textContent = 'Get Shipping Rates';
        }
    });
});

</script>


@endsection
