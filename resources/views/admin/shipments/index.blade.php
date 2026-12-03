
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    {{-- Page Header --}}
  <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Shipment Management
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage order shipments, couriers and tracking details.
        </p>
    </div>

    <a href="{{ route('admin.shipments.create') }}"
       class="rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">
        + Create Shipment
    </a>
</div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <form method="GET"
              action="{{ route('admin.shipments.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

              <select name="shipping_method_id"
        class="rounded-lg border border-gray-300 px-4 py-3">

    <option value="">All Couriers</option>

    @foreach($shippingMethods as $method)
        <option value="{{ $method->id }}"
            @selected(request('shipping_method_id') == $method->id)>
            {{ $method->name }}
        </option>
    @endforeach

</select>

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Order number, AWB or tracking number"
                   class="rounded-lg border border-gray-300 px-4 py-3">

            <select name="status"
                    class="rounded-lg border border-gray-300 px-4 py-3">
                <option value="">All Shipment Statuses</option>
                @foreach(['pending', 'booked', 'pickup_scheduled', 'shipped', 'in_transit', 'out_for_delivery', 'delivered', 'cancelled', 'returned'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                    Search
                </button>

                <a href="{{ route('admin.shipments.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Shipment Table --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[1100px] text-left text-sm">

            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Order Number</th>
                    <th class="px-5 py-4">Customer</th>
                    <th class="px-5 py-4">Courier</th>
                    <th class="px-5 py-4">Tracking Number</th>
                    <th class="px-5 py-4">AWB Number</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Shipping Charge</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($shipments as $shipment)

                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4">
                            {{ $shipments->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-green-700">
                            {{ $shipment->order->order_number ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $shipment->order->customer->name ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $shipment->shippingMethod->name ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $shipment->tracking_number ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $shipment->awb_number ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ ucwords(str_replace('_', ' ', $shipment->status)) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            ₹{{ number_format((float) $shipment->shipping_charge, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            class="px-5 py-12 text-center text-gray-500">
                            No shipments found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $shipments->links() }}
    </div>

</div>
@endsection
