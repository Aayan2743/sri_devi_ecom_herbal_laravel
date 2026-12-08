
@extends('telecaller.layouts.app')

@section('title', 'Customer Orders')
@section('page-heading', 'Customer Orders')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Order History</h2>
            <p class="text-sm text-gray-500">
                {{ $customer->name }} - Customer #{{ $customer->id }}
            </p>
        </div>

        <a href="{{ route('telecaller.customers.show', $customer->id) }}"
           class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-1"></i> Back to Customer
        </a>
    </div>

    @forelse($orders as $order)
        <div class="bg-white border rounded-xl overflow-hidden">

            <div class="p-4 flex justify-between items-start flex-wrap gap-3 border-b">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        {{ $order->order_number }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $order->created_at?->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="font-bold text-gray-800">
                        ₹{{ number_format((float) $order->total_amount, 2) }}
                    </p>
                    <p class="text-xs mt-1 text-gray-500">
                        {{ ucfirst($order->payment_status) }}
                    </p>
                </div>
            </div>

            <div class="p-4 space-y-2">
                @foreach($order->items as $item)
                    <div class="flex justify-between gap-3 bg-gray-50 rounded-lg p-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $item->product_name }}
                            </p>

                            @if($item->variant_name)
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $item->variant_name }}
                                </p>
                            @endif

                            <p class="text-xs text-gray-500 mt-1">
                                Quantity: {{ $item->quantity }}
                            </p>
                        </div>

                        <p class="font-semibold whitespace-nowrap">
                            ₹{{ number_format((float) $item->total, 2) }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="px-4 py-3 border-t flex gap-4 flex-wrap text-xs text-gray-500">
                <span>
                    Order Status:
                    <strong class="text-gray-800">
                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                    </strong>
                </span>

                <span>
                    Payment:
                    <strong class="text-gray-800">
                        {{ ucfirst($order->payment_status) }}
                    </strong>
                </span>
            </div>

        </div>
    @empty
        <div class="bg-white border rounded-xl p-8 text-center text-gray-500">
            No orders found for this customer.
        </div>
    @endforelse

    @if($orders->hasPages())
        <div>{{ $orders->links() }}</div>
    @endif

</div>
@endsection
