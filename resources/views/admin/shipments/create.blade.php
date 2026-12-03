
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    <div class="mb-6">
        <a href="{{ route('admin.shipments.index') }}"
           class="text-sm text-green-700 hover:underline">
            ← Back to Shipments
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Create Shipment
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Assign a courier to a customer order.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('admin.shipments.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Select Order --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Select Order *
                </label>

                <select name="order_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3">

                    <option value="">Select an Order</option>

                    @foreach($orders as $order)
                        <option value="{{ $order->id }}"
                            @selected(old('order_id') == $order->id)>

                            {{ $order->order_number }}
                            - {{ $order->customer->name ?? 'Customer' }}
                            - ₹{{ number_format((float) $order->total_amount, 2) }}

                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Select Courier --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Shipping Method *
                </label>

                <select name="shipping_method_id"
                        id="shippingMethod"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3">

                    <option value="">Select Courier</option>

                    @foreach($shippingMethods as $method)
                        <option value="{{ $method->id }}"
                                data-type="{{ $method->type }}"
                                @selected(old('shipping_method_id') == $method->id)>
                            {{ $method->name }}
                            ({{ strtoupper($method->type) }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Tracking Number --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Tracking Number
                </label>

                <input type="text"
                       name="tracking_number"
                       value="{{ old('tracking_number') }}"
                       placeholder="Enter tracking number"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            {{-- AWB Number --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    AWB Number
                </label>

                <input type="text"
                       name="awb_number"
                       value="{{ old('awb_number') }}"
                       placeholder="Enter AWB number"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            {{-- Courier Name --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Courier Name
                </label>

                <input type="text"
                       name="courier_name"
                       value="{{ old('courier_name') }}"
                       placeholder="Enter courier service name"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            {{-- Shipping Charge --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Shipping Charge (₹) *
                </label>

                <input type="number"
                       name="shipping_charge"
                       value="{{ old('shipping_charge', 0) }}"
                       min="0"
                       step="0.01"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            {{-- Notes --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Notes
                </label>

                <textarea name="notes"
                          rows="3"
                          placeholder="Additional shipment information..."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3">{{ old('notes') }}</textarea>
            </div>

            {{-- Submit --}}
            <div class="flex flex-wrap gap-3 pt-3">

                <button type="submit"
                        class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">
                    Create Shipment
                </button>

                <a href="{{ route('admin.shipments.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

            </div>

        </form>
    </div>
</div>
@endsection
