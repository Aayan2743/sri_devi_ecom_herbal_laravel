
@extends('telecaller.layouts.app')

@section('title', 'Customer Cart')
@section('page-heading', 'Customer Cart Items')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Cart Items</h2>
            <p class="text-sm text-gray-500">
                {{ $customer->name }} - Customer #{{ $customer->id }}
            </p>
        </div>

        <a href="{{ route('telecaller.customers.show', $customer->id) }}"
           class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-1"></i> Back to Customer
        </a>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">
        <div class="px-4 py-3 border-b flex justify-between">
            <h3 class="font-semibold text-gray-800">Cart Products</h3>
            <span class="text-sm text-gray-500">{{ $items->total() }} Items</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Variant</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">
                                    {{ $item->product->name ?? 'Product unavailable' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    Product ID: {{ $item->product_id }}
                                </div>
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->variant->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                ₹{{ number_format((float) $item->unit_price, 2) }}
                            </td>

                            <td class="px-4 py-3">{{ $item->quantity }}</td>

                            <td class="px-4 py-3 font-semibold">
                                ₹{{ number_format($item->quantity * $item->unit_price, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">
                                No cart items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="p-4 border-t">{{ $items->links() }}</div>
        @endif
    </div>

</div>
@endsection
