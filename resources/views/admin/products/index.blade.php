
@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-heading', 'Products')

@section('content')

@php
    $totalProducts = $totalProducts ?? $products->total();
    $inStockProducts = $inStockProducts ?? 0;
    $lowStockProducts = $lowStockProducts ?? 0;
    $inventoryValue = $inventoryValue ?? 0;
@endphp

<div class="space-y-5">

    {{-- Page heading --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Products</h2>
            <p class="text-sm text-gray-500">Manage your product catalog.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            <span class="text-lg leading-none">+</span>
            Add Product
        </a>
    </div>





    {{-- Dashboard statistics --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

        <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 p-5 text-white shadow-sm">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative flex items-center justify-between">
                <span class="text-xs font-medium text-white/85">Total products</span>
                <span class="rounded-lg bg-white/20 p-2">♧</span>
            </div>
            <h3 class="relative mt-3 text-2xl font-bold">{{ number_format($totalProducts) }}</h3>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 p-5 text-white shadow-sm">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative flex items-center justify-between">
                <span class="text-xs font-medium text-white/85">In stock</span>
                <span class="rounded-lg bg-white/20 p-2">◇</span>
            </div>
            <h3 class="relative mt-3 text-2xl font-bold">{{ number_format($inStockProducts) }}</h3>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 p-5 text-white shadow-sm">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative flex items-center justify-between">
                <span class="text-xs font-medium text-white/85">Low stock</span>
                <span class="rounded-lg bg-white/20 p-2">⚠</span>
            </div>
            <h3 class="relative mt-3 text-2xl font-bold">{{ number_format($lowStockProducts) }}</h3>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 p-5 text-white shadow-sm">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative flex items-center justify-between">
                <span class="text-xs font-medium text-white/85">Inventory value</span>
                <span class="rounded-lg bg-white/20 p-2">₹</span>
            </div>
            <h3 class="relative mt-3 text-2xl font-bold">
                ₹{{ number_format((float) $inventoryValue, 2) }}
            </h3>
        </div>

    </div>

    {{-- Product list --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- Search and filters --}}
        <div class="border-b border-gray-100 p-4">

            <form method="GET" action="{{ route('admin.products.index') }}"
                  class="flex flex-wrap items-center gap-2">

                <div class="relative min-w-[220px] flex-1 sm:flex-none">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">⌕</span>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Search products..."
                           class="w-full rounded-lg border border-gray-200 py-2 pl-9 pr-3 text-sm outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                </div>

                <select name="category_id"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-indigo-400">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-indigo-400">
                    <option value="">All status</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>

                <button type="button"
                        onclick="document.getElementById('advancedFilters').classList.toggle('hidden')"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-50">
                    ☷ Advanced
                </button>

                <button type="submit"
                        class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">
                    Search
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                    Reset
                </a>

                {{-- Advanced filters --}}
                <div id="advancedFilters"
                     class="{{ request()->filled('brand_id') || request()->filled('product_type') ? '' : 'hidden' }} w-full border-t border-gray-100 pt-4">

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <select name="brand_id"
                                class="rounded-lg border border-gray-200 px-3 py-2.5 text-sm">
                            <option value="">All brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(request('brand_id') == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="product_type"
                                class="rounded-lg border border-gray-200 px-3 py-2.5 text-sm">
                            <option value="">All product types</option>
                            <option value="simple" @selected(request('product_type') === 'simple')>Simple</option>
                            <option value="variable" @selected(request('product_type') === 'variable')>Variable</option>
                        </select>

                    </div>
                </div>

            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="w-12 px-4 py-3">
                            <input type="checkbox" id="selectAll"
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        </th>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)

                        @php
                            $stock = (int) ($product->stock_quantity ?? $product->stock ?? 0);
                            $primaryImage = $product->images->firstWhere('is_primary', true)
                                ?? $product->images->first();
                        @endphp

                        <tr class="transition hover:bg-gray-50/80">

                            <td class="px-4 py-3">
                                <input type="checkbox"
                                       name="selected_products[]"
                                       value="{{ $product->id }}"
                                       class="product-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </td>

                            {{-- Product details --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-indigo-50">
                                        @if($primaryImage)
                                            <img src="{{ Storage::disk('public')->url($primaryImage->image_path) }}"
                                                 alt="{{ $product->name }}"
                                                 class="h-full w-full object-cover">
                                        @else
                                            <span class="text-lg text-indigo-500">▧</span>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            {{ $product->sku ?: 'No SKU' }}
                                            @if($product->is_featured)
                                                <span class="ml-1 text-amber-500">★ Featured</span>
                                            @endif
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td class="px-4 py-3">
                                @if($product->product_type === 'simple')
                                    <p class="font-semibold text-gray-800">
                                        ₹{{ number_format((float) ($product->sale_price ?? $product->price), 2) }}
                                    </p>

                                    @if($product->sale_price && $product->price > $product->sale_price)
                                        <p class="text-xs text-gray-400 line-through">
                                            ₹{{ number_format((float) $product->price, 2) }}
                                        </p>
                                    @endif
                                @else
                                    <span class="text-xs text-gray-400">Variant pricing</span>
                                @endif
                            </td>

                            {{-- Stock --}}
                            <td class="px-4 py-3">
                                @if($product->product_type === 'variable')
                                    <span class="text-xs text-gray-400">Manage variants</span>
                                @else
                                    <div class="flex items-center gap-2">
                                        <span class="w-8 font-medium {{ $stock <= 0 ? 'text-red-500' : ($stock <= 10 ? 'text-amber-500' : 'text-gray-700') }}">
                                            {{ $stock }}
                                        </span>
                                        <div class="h-1.5 w-14 overflow-hidden rounded-full bg-gray-100">
                                            <div class="h-full rounded-full {{ $stock <= 0 ? 'bg-red-500' : ($stock <= 10 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                                 style="width: {{ min(100, max(0, $stock)) }}%">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                @if($product->is_active)
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       title="View / Edit product"
                                       class="rounded-lg p-2 text-gray-500 transition hover:bg-indigo-50 hover:text-indigo-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                        </svg>
                                    </a>

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       title="Edit product"
                                       class="rounded-lg p-2 text-gray-500 transition hover:bg-blue-50 hover:text-blue-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 4l4 4M4 20l4-.8L19 8a2.1 2.1 0 00-3-3L5 16l-1 4z"/>
                                        </svg>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.products.destroy', $product) }}"
                                          data-confirm="Are you sure you want to delete {{ $product->name }}?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Delete product"
                                                class="rounded-lg p-2 text-gray-500 transition hover:bg-red-50 hover:text-red-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </form>

                                    @if($product->product_type === 'variable')
                                        <a href="{{ route('admin.products.variants.manage', $product) }}"
                                           title="Manage variants"
                                           class="rounded-lg px-2 py-1 text-xs font-medium text-purple-600 hover:bg-purple-50">
                                            Variants
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.products.images.manage', $product) }}"
                                       title="Manage images"
                                       class="rounded-lg px-2 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                        Images
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center">
                                <div class="text-3xl text-gray-300">▧</div>
                                <p class="mt-3 font-semibold text-gray-700">No products found</p>
                                <p class="mt-1 text-sm text-gray-400">Try changing your filters or add a new product.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
            <p class="text-xs text-gray-500">
                Showing
                <span class="font-semibold text-gray-700">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span>
                of
                <span class="font-semibold text-gray-700">{{ $products->total() }}</span>
                products
            </p>

            <div>
                {{ $products->onEachSide(1)->links() }}
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');

    selectAll?.addEventListener('change', function () {
        document.querySelectorAll('.product-checkbox').forEach(function (checkbox) {
            checkbox.checked = selectAll.checked;
        });
    });
});
</script>

@endsection
