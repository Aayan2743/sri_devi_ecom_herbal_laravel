
@extends('telecaller.layouts.app')

@section('title', 'Customer Details')
@section('page-heading', 'Customer Details')

@section('content')

<div class="space-y-5">

    {{-- Back and Header --}}
    
{{-- Back and Header --}}
<div class="flex items-center justify-between flex-wrap gap-3">
    <div>
        <h2 class="text-lg font-semibold text-gray-800">Customer Profile</h2>
        <p class="text-xs text-gray-500 mt-1">
            Customer information, cart, wishlist, orders and addresses
        </p>
    </div>

    <div class="flex items-center gap-2 flex-wrap">

        <a href="{{ route('telecaller.customers.checkout.create', $customer->id) }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
            <i class="fas fa-shopping-cart"></i>
            Create Checkout Link
        </a>

        <a href="{{ route('telecaller.customers.index') }}"
           class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Customers
        </a>

    </div>
</div>


    {{-- Customer Profile --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <div class="flex items-center gap-4 flex-wrap">

            <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center overflow-hidden shrink-0">
                @if($customer->profile_image)
                    <img src="{{ asset('storage/'.$customer->profile_image) }}"
                         class="w-full h-full object-cover"
                         alt="{{ $customer->name }}">
                @else
                    <span class="text-xl font-bold text-blue-600">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </span>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <h3 class="text-lg font-semibold text-gray-800">
                    {{ $customer->name }}
                </h3>
                <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                <p class="text-sm text-gray-500">{{ $customer->mobile }}</p>
            </div>

            <span class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $customer->is_active
                    ? 'bg-green-50 text-green-700'
                    : 'bg-red-50 text-red-700' }}">
                {{ $customer->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-t border-gray-100 mt-4 pt-4">

            <div>
                <p class="text-xs text-gray-500">Customer ID</p>
                <p class="text-sm font-semibold text-gray-800 mt-1">
                    #{{ $customer->id }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Registered On</p>
                <p class="text-sm font-semibold text-gray-800 mt-1">
                    {{ $customer->created_at?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Total Orders</p>
                <p class="text-sm font-semibold text-gray-800 mt-1">
                    {{ $customer->orders_count }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Total Paid</p>
                <p class="text-sm font-semibold text-green-600 mt-1">
                    ₹{{ number_format((float) ($customer->total_spent ?? 0), 2) }}
                </p>
            </div>

        </div>
    </div>

    {{-- Customer Activity Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- Cart Items --}}
        <a href="{{ route('telecaller.customers.cart', $customer->id) }}"
           class="bg-white border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:shadow-sm transition group">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Cart Items</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $cartItemsCount }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-lg"></i>
                </div>
            </div>

            <p class="text-xs text-blue-600 mt-4 group-hover:underline">
                View Cart Items <i class="fas fa-arrow-right ml-1"></i>
            </p>
        </a>

        {{-- Wishlist Items --}}
        <a href="{{ route('telecaller.customers.wishlist', $customer->id) }}"
           class="bg-white border border-gray-200 rounded-xl p-4 hover:border-pink-400 hover:shadow-sm transition group">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Wishlist Items</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $wishlistItemsCount }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center">
                    <i class="fas fa-heart text-lg"></i>
                </div>
            </div>

            <p class="text-xs text-pink-600 mt-4 group-hover:underline">
                View Wishlist <i class="fas fa-arrow-right ml-1"></i>
            </p>
        </a>

        {{-- Orders --}}
        <a href="{{ route('telecaller.customers.orders', $customer->id) }}"
           class="bg-white border border-gray-200 rounded-xl p-4 hover:border-green-400 hover:shadow-sm transition group">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Orders</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $ordersCount }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="fas fa-box text-lg"></i>
                </div>
            </div>

            <p class="text-xs text-green-600 mt-4 group-hover:underline">
                View Orders <i class="fas fa-arrow-right ml-1"></i>
            </p>
        </a>

        {{-- Saved Addresses --}}
        <a href="{{ route('telecaller.customers.addresses', $customer->id) }}"
           class="bg-white border border-gray-200 rounded-xl p-4 hover:border-orange-400 hover:shadow-sm transition group">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Saved Addresses</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $addressesCount }}
                    </h3>
                </div>

                <div class="w-11 h-11 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-lg"></i>
                </div>
            </div>

            <p class="text-xs text-orange-600 mt-4 group-hover:underline">
                View Addresses <i class="fas fa-arrow-right ml-1"></i>
            </p>
        </a>

    </div>


    {{-- Customer Call History --}}
<div class="bg-white border border-gray-200 rounded-xl p-4">

    <h3 class="text-sm font-semibold text-gray-800 mb-4">
        <i class="fas fa-phone text-green-600 mr-2"></i>
        Customer Call History
    </h3>

    @forelse($customer->callLogs as $call)

        <div class="border rounded-lg p-3 mb-3">

            <p class="font-semibold text-gray-800">
                {{ ucfirst($call->call_type) }} Call
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ $call->created_at->format('d M Y, h:i A') }}
            </p>

            <p class="text-sm mt-2">
                Status: {{ ucfirst($call->call_status) }}
            </p>

            <p class="text-sm">
                Outcome: {{ ucfirst(str_replace('_', ' ', $call->call_outcome)) }}
            </p>

            <p class="text-sm">
                Remarks: {{ $call->remarks ?? '-' }}
            </p>

            @if($call->next_followup_at)
                <p class="text-sm text-orange-600 mt-2">
                    Next Follow-up:
                    {{ $call->next_followup_at->format('d M Y, h:i A') }}
                </p>
            @endif

        </div>

    @empty

        <p class="text-sm text-gray-500 text-center py-5">
            No call history available.
        </p>

    @endforelse

</div>

    {{-- Delivery Addresses Preview --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-sm font-semibold text-gray-800">
                <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                Saved Addresses
            </h3>
            <span class="text-xs text-gray-500">
                {{ $addresses->count() }} Addresses
            </span>
        </div>

        <div class="p-4">
            @forelse($addresses as $address)
                <div class="border border-gray-100 rounded-lg p-3 mb-3 last:mb-0">

                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $address->name }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $address->mobile }}
                            </p>
                        </div>

                        <div class="flex gap-2 flex-wrap">
                            <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-600">
                                {{ ucfirst($address->address_type ?? 'Address') }}
                            </span>

                            @if($address->is_default)
                                <span class="text-xs px-2 py-1 rounded bg-green-50 text-green-700">
                                    Default
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mt-2">
                        {{ $address->address_line1 }}
                        {{ $address->address_line2 }}
                        @if($address->landmark)
                            , {{ $address->landmark }}
                        @endif
                    </p>

                    <p class="text-sm text-gray-600">
                        {{ $address->city }}, {{ $address->state }}
                        - {{ $address->pincode }}, {{ $address->country }}
                    </p>

                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-5">
                    No saved addresses found.
                </p>
            @endforelse
        </div>
    </div>

    {{-- Order History --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-4 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800">
                <i class="fas fa-shopping-bag text-blue-500 mr-2"></i>
                Order History
            </h3>
        </div>

        @forelse($orders as $order)

            <div class="p-4 border-b border-gray-100 last:border-0">

                <div class="flex justify-between items-start flex-wrap gap-2">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $order->order_number }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $order->created_at?->format('d M Y, h:i A') }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
    Telecaller:
    <strong class="text-gray-700">
        {{ $call->telecaller->name ?? 'Unknown' }}
    </strong>
</p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">
                            ₹{{ number_format((float) $order->total_amount, 2) }}
                        </p>
                        <p class="text-xs mt-1 text-gray-500">
                            Payment:
                            <span class="font-medium {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-orange-600' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="mt-3 space-y-2">
                    @foreach($order->items as $item)
                        <div class="flex justify-between gap-3 text-xs bg-gray-50 rounded-lg p-2">
                            <div>
                                <p class="font-medium text-gray-700">
                                    {{ $item->product_name }}
                                </p>

                                @if($item->variant_name)
                                    <p class="text-gray-500 mt-1">
                                        {{ $item->variant_name }}
                                    </p>
                                @endif

                                <p class="text-gray-500 mt-1">
                                    Qty: {{ $item->quantity }}
                                </p>
                            </div>

                            <p class="font-semibold text-gray-700 whitespace-nowrap">
                                ₹{{ number_format((float) $item->total, 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="flex gap-4 flex-wrap mt-3 text-xs text-gray-500">
                    <span>
                        Order Status:
                        <strong class="text-gray-700">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </strong>
                    </span>

                    <span>
                        Payment Method:
                        <strong class="text-gray-700">
                            {{ $order->payment_method ?: '-' }}
                        </strong>
                    </span>
                </div>

            </div>

        @empty
            <p class="text-sm text-gray-500 text-center py-8">
                No orders found for this customer.
            </p>
        @endforelse

        @if($orders->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

    {{-- Return History --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-4 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-800">
                <i class="fas fa-undo text-orange-500 mr-2"></i>
                Return & Refund History
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Return Number</th>
                        <th class="px-4 py-3">Request Type</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Refund Amount</th>
                        <th class="px-4 py-3">Requested Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($returns as $return)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-700">
                                {{ $return->return_number }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ ucfirst($return->request_type) }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-700">
                                    {{ ucfirst(str_replace('_', ' ', $return->status)) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-700">
                                ₹{{ number_format((float) $return->refund_amount, 2) }}
                            </td>

                            <td class="px-4 py-3 text-gray-500">
                                {{ $return->requested_at?->format('d M Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                No return requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($returns->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $returns->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
