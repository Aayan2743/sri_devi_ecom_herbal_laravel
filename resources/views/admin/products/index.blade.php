
@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-heading', 'Product Management')

@section('content')

<div class="space-y-6">

    {{-- Heading --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Products</h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage your store products.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm text-white hover:bg-green-800">
            + Add Product
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.products.index') }}"
        class="grid gap-3 rounded-xl border bg-white p-4 sm:grid-cols-2 lg:grid-cols-5">

        <input type="text" name="search" value="{{ $search }}"
            placeholder="Product name or SKU"
            class="rounded-lg border px-3 py-2.5">

        <select name="category_id" class="rounded-lg border px-3 py-2.5">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="brand_id" class="rounded-lg border px-3 py-2.5">
            <option value="">All Brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}"
                    @selected(request('brand_id') == $brand->id)>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>

        <select name="product_type" class="rounded-lg border px-3 py-2.5">
            <option value="">All Product Types</option>
            <option value="simple" @selected(request('product_type') === 'simple')>
                Simple
            </option>
            <option value="variable" @selected(request('product_type') === 'variable')>
                Variable
            </option>
        </select>

        <select name="status" class="rounded-lg border px-3 py-2.5">
            <option value="">All Statuses</option>
            <option value="1" @selected(request('status') === '1')>Active</option>
            <option value="0" @selected(request('status') === '0')>Inactive</option>
        </select>

        <div class="flex gap-2 sm:col-span-2 lg:col-span-5">
            <button type="submit"
                class="rounded-lg bg-gray-800 px-5 py-2.5 text-white">
                Apply Filters
            </button>

            <a href="{{ route('admin.products.index') }}"
                class="rounded-lg border px-5 py-2.5 text-gray-600">
                Reset
            </a>
        </div>
    </form>

    {{-- Products table --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="flex items-center justify-between border-b p-4">
            <h3 class="font-semibold text-gray-800">All Products</h3>
            <span class="text-sm text-gray-500">
                {{ $products->total() }} products
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">SKU</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Brand</th>
                        <th class="px-5 py-4">Type</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </p>
                                @if($product->is_featured)
                                    <span class="text-xs text-amber-600">★ Featured</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-500">
                                {{ $product->sku ?: '—' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $product->category?->name ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $product->brand?->name ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($product->product_type === 'variable')
                                    <span class="rounded bg-purple-100 px-2 py-1 text-xs text-purple-700">
                                        Variable
                                    </span>
                                @else
                                    <span class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-700">
                                        Simple
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($product->product_type === 'simple')
                                    ₹{{ number_format((float) ($product->sale_price ?? $product->price), 2) }}
                                @else
                                    <span class="text-gray-400">Set variants</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="rounded-lg p-2 text-blue-600 hover:bg-blue-50"
                                        title="Edit Product">
                                        ✏️
                                    </a>

                                    <form method="POST"
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        data-confirm="Are you sure you want to delete {{ $product->name }}?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg p-2 text-red-600 hover:bg-red-50"
                                            title="Delete Product">
                                            🗑️
                                        </button>
                                    </form>

                                    @if($product->product_type === 'variable')
                                            <a href="{{ route('admin.products.variants.manage', $product) }}"
                                                class="rounded-lg p-2 text-purple-600 hover:bg-purple-50"
                                                title="Manage Variations">
                                                Variants
                                            </a>
                                        @endif

                                        <a href="{{ route('admin.products.images.manage', $product) }}"
                                        class="rounded-lg p-2 text-blue-600 hover:bg-blue-50"
                                        title="Manage Images">
                                            Images
                                        </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-500">
                                No products found. Add your first product.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t p-4">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection
