
@extends('admin.layouts.app')

@section('title', 'Product Variations')
@section('page-heading', 'Product Variations')

@section('content')

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">Product Variations</h2>
        <p class="mt-1 text-sm text-gray-500">
            View all variations across your products.
        </p>
    </div>

    <form method="GET" action="{{ route('admin.product-variants.index') }}"
        class="flex flex-wrap gap-2">
        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Search product name or SKU..."
            class="w-full max-w-sm rounded-lg border px-4 py-2.5">

        <button type="submit"
            class="rounded-lg bg-gray-800 px-5 py-2.5 text-white">
            Search
        </button>

        <a href="{{ route('admin.product-variants.index') }}"
            class="rounded-lg border px-5 py-2.5 text-gray-600">
            Reset
        </a>
    </form>

    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Variation</th>
                        <th class="px-5 py-4">SKU</th>
                        <th class="px-5 py-4">Attributes</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Stock</th>
                        <th class="px-5 py-4">Manage</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($variants as $variant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 font-medium">
                                {{ $variant->product?->name ?? 'Deleted product' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $variant->name ?: 'Variation #' . $variant->id }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $variant->sku ?: '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @foreach($variant->attributeValues as $value)
                                    <span class="mr-1 inline-block rounded bg-blue-50 px-2 py-1 text-xs text-blue-700">
                                        {{ $value->value }}
                                    </span>
                                @endforeach
                            </td>

                            <td class="px-5 py-4">
                                ₹{{ number_format((float) $variant->price, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $variant->stock_quantity }}
                            </td>

                            <td class="px-5 py-4">
                                @if($variant->product)
                                    <a href="{{ route('admin.products.variants.manage', $variant->product) }}"
                                        class="text-blue-600 hover:underline">
                                        Manage product
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-500">
                                No product variations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t p-4">
            {{ $variants->links() }}
        </div>
    </div>

</div>

@endsection
