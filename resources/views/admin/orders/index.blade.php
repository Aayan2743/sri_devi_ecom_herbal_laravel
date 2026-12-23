
@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-heading', 'Orders')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Orders</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage and track customer orders.
            </p>
        </div>

        <div class="bg-white border rounded-lg px-4 py-3">
            <span class="text-sm text-gray-500">Total Orders</span>
            <p class="text-xl font-bold text-gray-800">
                {{ number_format($orders->total()) }}
            </p>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="bg-white rounded-xl shadow-sm border p-5">

        <form method="GET"
              action="{{ route('admin.orders.index') }}"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-8 gap-3">

               <input
    type="date"
    name="from_date"
    value="{{ request('from_date') }}"
    title="From Date"
    class="w-full rounded-lg border-gray-300 text-sm"
>

<input
    type="date"
    name="to_date"
    value="{{ request('to_date') }}"
    title="To Date"
    class="w-full rounded-lg border-gray-300 text-sm"
>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Order number / Customer"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600"
            >

            <select name="ordered_by"
        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

    <option value="">All Order Sources</option>

    <option value="customer"
        @selected(request('ordered_by') === 'customer')>
        Customer Orders
    </option>

    <option value="telecaller"
        @selected(request('ordered_by') === 'telecaller')>
        Telecaller Orders
    </option>

</select>

          

            <select name="order_status"
                    class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">All Order Status</option>
                @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('order_status') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <select name="payment_status"
                    class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">All Payment Status</option>
                @foreach(['pending', 'paid', 'failed', 'refunded', 'partially_refunded'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('payment_status') === $status)>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>

            <select name="payment_method"
                    class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">All Payment Methods</option>
                @foreach(['cod', 'razorpay', 'payu', 'phonepe'] as $method)
                    <option value="{{ $method }}"
                        @selected(request('payment_method') === $method)>
                        {{ strtoupper($method) }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-green-700 hover:bg-green-800 text-white rounded-lg px-4 py-2 text-sm font-medium">
                    Search
                </button>

                <a href="{{ route('admin.orders.index') }}"
                   class="px-4 py-2 border rounded-lg text-sm flex items-center">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="overflow-x-auto">

           <table class="w-full min-w-[1200px] divide-y divide-gray-200">

    <thead class="bg-gray-50">
        <tr>
            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Order
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Customer
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Ordered By
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Items
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Total
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Payment
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Order Status
            </th>

            <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                Date
            </th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-100">

        @forelse($orders as $order)

            <tr class="hover:bg-gray-50 transition">

                {{-- Order Number --}}
                <td class="px-5 py-4">
                    <a href="{{ route('admin.orders.show', $order->id) }}"
                       class="font-semibold text-green-700 hover:text-green-900 hover:underline">
                        {{ $order->order_number }}
                    </a>

                    <p class="text-xs text-gray-400 mt-1">
                        ID: {{ $order->id }}
                    </p>
                </td>

                {{-- Customer Details --}}
                <td class="px-5 py-4">
                    <p class="text-sm font-medium text-gray-800">
                        {{ $order->customer?->name ?? 'Guest / Deleted Customer' }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $order->customer?->mobile ?? $order->customer?->email ?? '-' }}
                    </p>
                </td>

                {{-- Ordered By --}}
                <td class="px-5 py-4">
                    @if($order->created_by_telecaller_id)

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                            Telecaller
                        </span>

                        <p class="text-sm font-medium text-gray-800 mt-2">
                            {{ $order->createdByTelecaller?->name ?? 'Unknown Telecaller' }}
                        </p>

                    @else

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Customer
                        </span>

                        <p class="text-xs text-gray-500 mt-2">
                            Online Order
                        </p>

                    @endif
                </td>

                {{-- Items --}}
                <td class="px-5 py-4">
                    <p class="text-sm font-medium text-gray-700">
                        {{ $order->items->sum('quantity') }} units
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $order->items->count() }} products
                    </p>
                </td>

                {{-- Total --}}
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="font-semibold text-gray-800">
                        ₹{{ number_format((float) $order->total_amount, 2) }}
                    </span>
                </td>

                {{-- Payment --}}
                <td class="px-5 py-4">
                    <p class="text-sm font-medium text-gray-700">
                        {{ strtoupper($order->payment_method ?? '-') }}
                    </p>

                    <span class="text-xs text-gray-500">
                        {{ ucfirst($order->payment_status ?? 'pending') }}
                    </span>
                </td>

                {{-- Order Status --}}
                <td class="px-5 py-4">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'confirmed' => 'bg-blue-100 text-blue-800',
                            'processing' => 'bg-indigo-100 text-indigo-800',
                            'shipped' => 'bg-purple-100 text-purple-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                        ];

                        $status = strtolower($order->order_status ?? 'pending');
                    @endphp

                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap
                        {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($status) }}
                    </span>
                </td>

                {{-- Date --}}
                <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                    {{ $order->created_at?->format('d M Y') }}

                    <p class="text-xs text-gray-400 mt-1">
                        {{ $order->created_at?->format('h:i A') }}
                    </p>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="px-5 py-12 text-center">

                    <p class="text-gray-500 font-medium">
                        No orders found.
                    </p>

                    <p class="text-sm text-gray-400 mt-1">
                        Try changing your search or filters.
                    </p>

                </td>
            </tr>

        @endforelse

    </tbody>

</table>

        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="p-5 border-t">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
