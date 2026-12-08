
@extends('telecaller.layouts.app')

@section('title', 'Customer Wishlist')
@section('page-heading', 'Customer Wishlist')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Wishlist Items</h2>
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
            <h3 class="font-semibold text-gray-800">Wishlist Products</h3>
            <span class="text-sm text-gray-500">{{ $items->total() }} Items</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Product ID</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Availability</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $item->product->name ?? 'Product unavailable' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->product_id }}
                            </td>

                            <td class="px-4 py-3">
                                @if($item->product)
                                    ₹{{ number_format((float) ($item->product->sale_price ?? $item->product->price ?? 0), 2) }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                @if($item->product && $item->product->is_active)
                                    <span class="px-2 py-1 rounded-full bg-green-50 text-green-700 text-xs">
                                        Available
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full bg-red-50 text-red-700 text-xs">
                                        Unavailable
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-500">
                                No wishlist items found.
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
