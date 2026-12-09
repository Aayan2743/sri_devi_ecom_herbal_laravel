
@extends('telecaller.layouts.app')

@section('content')

<div class="p-4 md:p-6 space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Orders</h1>
            <p class="text-sm text-gray-500 mt-1">
                Orders completed by you.
            </p>
        </div>

        <div class="bg-green-50 border border-green-100 rounded-xl px-5 py-3">
            <p class="text-sm text-green-700">Total Orders</p>
            <p class="text-2xl font-bold text-green-800">
                {{ $orders->total() }}
            </p>
        </div>

    </div>


    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">

        <form method="GET" action="{{ route('telecaller.orders.index') }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">

                {{-- Search --}}
                <div class="lg:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Search
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Order number, customer, mobile, product..."
                        class="w-full h-11 rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-100"
                    >
                </div>

                {{-- Payment Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Payment Status
                    </label>

                    <select name="payment_status"
                        class="w-full h-11 rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-100">

                        <option value="">All Payments</option>
                        <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
                        <option value="paid" @selected(request('payment_status') === 'paid')>Paid</option>
                        <option value="failed" @selected(request('payment_status') === 'failed')>Failed</option>
                        <option value="refunded" @selected(request('payment_status') === 'refunded')>Refunded</option>

                    </select>
                </div>

                {{-- Order Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Order Status
                    </label>

                    <select name="order_status"
                        class="w-full h-11 rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-100">

                        <option value="">All Orders</option>
                        <option value="pending" @selected(request('order_status') === 'pending')>Pending</option>
                        <option value="confirmed" @selected(request('order_status') === 'confirmed')>Confirmed</option>
                        <option value="processing" @selected(request('order_status') === 'processing')>Processing</option>
                        <option value="shipped" @selected(request('order_status') === 'shipped')>Shipped</option>
                        <option value="delivered" @selected(request('order_status') === 'delivered')>Delivered</option>
                        <option value="cancelled" @selected(request('order_status') === 'cancelled')>Cancelled</option>

                    </select>
                </div>

                {{-- From Date --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        From Date
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full h-11 rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-100"
                    >
                </div>

                {{-- To Date --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        To Date
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full h-11 rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-100"
                    >
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-5">

                <button type="submit"
                    class="h-11 px-7 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-semibold">
                    Apply Filters
                </button>

                <a href="{{ route('telecaller.orders.index') }}"
                    class="h-11 px-7 flex items-center bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold">
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- Orders Accordion --}}
    <div class="space-y-4">

        @forelse($orders as $order)

            @php
                $paymentClass = match(strtolower($order->payment_status)) {
                    'paid' => 'bg-green-100 text-green-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'failed' => 'bg-red-100 text-red-700',
                    'refunded' => 'bg-purple-100 text-purple-700',
                    default => 'bg-gray-100 text-gray-700',
                };

                $statusClass = match(strtolower($order->order_status)) {
                    'delivered' => 'bg-green-100 text-green-700',
                    'shipped' => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-indigo-100 text-indigo-700',
                    'confirmed' => 'bg-teal-100 text-teal-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    default => 'bg-gray-100 text-gray-700',
                };

                $accordionId = 'order-' . $order->id;
            @endphp

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

                {{-- Accordion Header --}}
                <button
                    type="button"
                    class="w-full text-left p-4 md:p-5 hover:bg-gray-50 transition"
                    onclick="toggleOrderAccordion('{{ $accordionId }}', this)"
                    aria-expanded="false"
                    aria-controls="{{ $accordionId }}"
                >

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 items-center">

                        {{-- Order Number --}}
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Order Number</p>

                            <p class="font-bold text-gray-900">
                                {{ $order->order_number }}
                            </p>
                        </div>

                        {{-- Customer --}}
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Customer</p>

                            <p class="font-semibold text-gray-800">
                                {{ $order->customer?->name ?? 'N/A' }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ $order->customer?->mobile ?? 'N/A' }}
                            </p>
                        </div>

                        {{-- Date --}}
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Order Date</p>

                            <p class="font-semibold text-gray-800">
                                {{ $order->created_at?->format('d M Y') }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ $order->created_at?->format('h:i A') }}
                            </p>
                        </div>

                        {{-- Amount --}}
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Total Amount</p>

                            <p class="text-lg font-bold text-green-700">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </p>
                        </div>

                        {{-- Status and Arrow --}}
                        <div class="flex items-center justify-between sm:justify-start sm:flex-wrap gap-2">

                            <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $paymentClass }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>

                            <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->order_status) }}
                            </span>

                            <svg
                                class="accordion-arrow w-5 h-5 text-gray-500 transition-transform duration-200 ml-auto"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>

                        </div>

                    </div>

                    <div class="mt-3 text-xs font-semibold text-green-700">
                        <span class="accordion-label">View Items & Details</span>
                    </div>

                </button>


                {{-- Accordion Content --}}
                <div
                    id="{{ $accordionId }}"
                    class="hidden border-t border-gray-200"
                >

                    <div class="p-4 md:p-5 space-y-7">

                        {{-- Product Items --}}
                        <section>

                            <div class="flex flex-wrap justify-between items-center gap-2 mb-4">

                                <h3 class="font-bold text-gray-800">
                                    Order Items
                                </h3>

                                <span class="text-sm text-gray-500">
                                    {{ $order->items->count() }} products /
                                    {{ $order->items->sum('quantity') }} units
                                </span>

                            </div>

                            <div class="overflow-x-auto border border-gray-100 rounded-lg">

                                <table class="w-full min-w-[750px] text-sm">

                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                            <th class="px-4 py-3 text-left font-semibold text-gray-600">SKU</th>
                                            <th class="px-4 py-3 text-left font-semibold text-gray-600">HSN</th>
                                            <th class="px-4 py-3 text-right font-semibold text-gray-600">Price</th>
                                            <th class="px-4 py-3 text-center font-semibold text-gray-600">Qty</th>
                                            <th class="px-4 py-3 text-right font-semibold text-gray-600">Total</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-100">

                                        @forelse($order->items as $item)

                                            <tr class="hover:bg-gray-50">

                                                <td class="px-4 py-4">
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $item->product_name }}
                                                    </p>

                                                    @if($item->variant_name)
                                                        <p class="text-xs text-gray-500 mt-1">
                                                            Variant: {{ $item->variant_name }}
                                                        </p>
                                                    @endif
                                                </td>

                                                <td class="px-4 py-4 text-gray-600">
                                                    {{ $item->sku ?? '-' }}
                                                </td>

                                                <td class="px-4 py-4 text-gray-600">
                                                    {{ $item->hsn_code ?? '-' }}
                                                </td>

                                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                                    ₹{{ number_format($item->price, 2) }}
                                                </td>

                                                <td class="px-4 py-4 text-center">
                                                    {{ $item->quantity }}
                                                </td>

                                                <td class="px-4 py-4 text-right font-bold whitespace-nowrap">
                                                    ₹{{ number_format($item->total, 2) }}
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="6" class="p-6 text-center text-gray-500">
                                                    No order items found.
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </section>


                        {{-- Customer and Address --}}
                        <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                            <div class="border border-gray-200 rounded-xl p-4">

                                <h3 class="font-bold text-gray-800 mb-3">
                                    Customer Details
                                </h3>

                                <div class="space-y-2 text-sm">

                                    <p>
                                        <span class="text-gray-500">Name:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ $order->customer?->name ?? 'N/A' }}
                                        </span>
                                    </p>

                                    <p>
                                        <span class="text-gray-500">Mobile:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ $order->customer?->mobile ?? 'N/A' }}
                                        </span>
                                    </p>

                                    <p>
                                        <span class="text-gray-500">Email:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ $order->customer?->email ?? 'N/A' }}
                                        </span>
                                    </p>

                                </div>

                            </div>


                            <div class="border border-gray-200 rounded-xl p-4">

                                <h3 class="font-bold text-gray-800 mb-3">
                                    Delivery Address
                                </h3>

                                @if($order->address)

                                    <div class="text-sm text-gray-700 space-y-1">

                                        <p class="font-semibold">
                                            {{ $order->address->name ?? '' }}
                                        </p>

                                        <p>
                                            {{ $order->address->address_line_1 ?? '' }}
                                            {{ $order->address->address_line_2 ?? '' }}
                                        </p>

                                        <p>
                                            {{ $order->address->city ?? '' }},
                                            {{ $order->address->state ?? '' }}
                                            {{ $order->address->pincode ?? '' }}
                                        </p>

                                        <p>
                                            {{ $order->address->phone ?? '' }}
                                        </p>

                                    </div>

                                @else

                                    <p class="text-sm text-gray-500">
                                        No delivery address available.
                                    </p>

                                @endif

                            </div>

                        </section>


                        {{-- Payment Details --}}
                        <section>

                            <h3 class="font-bold text-gray-800 mb-3">
                                Payment Details
                            </h3>

                            <div class="border border-gray-200 rounded-xl overflow-x-auto">

                                <table class="w-full min-w-[550px] text-sm">

                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left">Gateway</th>
                                            <th class="px-4 py-3 text-left">Transaction ID</th>
                                            <th class="px-4 py-3 text-left">Status</th>
                                            <th class="px-4 py-3 text-right">Amount</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-100">

                                        @forelse($order->payments as $payment)

                                            <tr>
                                                <td class="px-4 py-3">
                                                    {{ ucfirst($payment->payment_gateway ?? $order->payment_method ?? '-') }}
                                                </td>

                                                <td class="px-4 py-3">
                                                    {{ $payment->transaction_id ?? $payment->gateway_payment_id ?? '-' }}
                                                </td>

                                                <td class="px-4 py-3">
                                                    {{ ucfirst($payment->status ?? '-') }}
                                                </td>

                                                <td class="px-4 py-3 text-right font-semibold">
                                                    ₹{{ number_format($payment->amount, 2) }}
                                                </td>
                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                                    No payment records found.
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </section>


                        {{-- Order Summary --}}
                        <section class="flex justify-end">

                            <div class="w-full sm:max-w-md bg-gray-50 rounded-xl p-5 space-y-3">

                                <h3 class="font-bold text-gray-800 mb-3">
                                    Order Summary
                                </h3>

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Subtotal</span>
                                    <span>₹{{ number_format($order->subtotal, 2) }}</span>
                                </div>

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Discount</span>
                                    <span>- ₹{{ number_format($order->discount, 2) }}</span>
                                </div>

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Shipping</span>
                                    <span>₹{{ number_format($order->shipping_charge, 2) }}</span>
                                </div>

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Tax</span>
                                    <span>₹{{ number_format($order->tax_amount, 2) }}</span>
                                </div>

                                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">

                                    <span class="font-bold text-gray-900">
                                        Grand Total
                                    </span>

                                    <span class="text-xl font-bold text-green-700">
                                        ₹{{ number_format($order->total_amount, 2) }}
                                    </span>

                                </div>

                            </div>

                        </section>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">

                <div class="text-5xl mb-4">📦</div>

                <h3 class="font-bold text-gray-800 text-lg">
                    No Orders Found
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Try changing your search or filter options.
                </p>

                <a href="{{ route('telecaller.orders.index') }}"
                    class="inline-block mt-4 text-green-700 font-semibold hover:underline">
                    Clear Filters
                </a>

            </div>

        @endforelse

    </div>


    {{-- Pagination --}}
    @if($orders->hasPages())
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            {{ $orders->links() }}
        </div>
    @endif

</div>


{{-- Accordion JavaScript --}}
<script>
    function toggleOrderAccordion(id, button) {

        const content = document.getElementById(id);
        const arrow = button.querySelector('.accordion-arrow');
        const label = button.querySelector('.accordion-label');

        if (!content) return;

        const isOpening = content.classList.contains('hidden');

        content.classList.toggle('hidden', !isOpening);

        button.setAttribute('aria-expanded', isOpening ? 'true' : 'false');

        if (arrow) {
            arrow.classList.toggle('rotate-180', isOpening);
        }

        if (label) {
            label.textContent = isOpening
                ? 'Hide Items & Details'
                : 'View Items & Details';
        }
    }
</script>

@endsection
