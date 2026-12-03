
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

        <a href="{{ route('admin.orders.index') }}"
           class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100">
            ← Back to Orders
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
        {{ session('success') }}
    </div>
@endif

    {{-- Order and Payment Status --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white border rounded-xl p-5">
            <p class="text-sm text-gray-500">Order Status</p>
          <form action="{{ route('admin.orders.update-status', $order->id) }}"
      method="POST"
      class="mt-4 flex flex-wrap items-center gap-3">

    @csrf
    @method('PATCH')

    <select name="order_status"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
        <option value="pending" @selected($order->order_status === 'pending')>
            Pending
        </option>

        <option value="confirmed" @selected($order->order_status === 'confirmed')>
            Confirmed
        </option>

        <option value="processing" @selected($order->order_status === 'processing')>
            Processing
        </option>

        <option value="shipped" @selected($order->order_status === 'shipped')>
            Shipped
        </option>

        <option value="delivered" @selected($order->order_status === 'delivered')>
            Delivered
        </option>

        <option value="cancelled" @selected($order->order_status === 'cancelled')>
            Cancelled
        </option>
    </select>

    <button type="submit"
            class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700">
        Update Status
    </button>
</form>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-sm text-gray-500">Payment Status</p>
            <h3 class="text-lg font-semibold mt-2">
                {{ ucfirst($order->payment_status) }}
            </h3>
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

@endsection
