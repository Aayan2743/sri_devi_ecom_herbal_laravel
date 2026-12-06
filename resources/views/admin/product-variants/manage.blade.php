
@extends('admin.layouts.app')

@section('title', 'Manage Product Variations')
@section('page-heading', 'Product Variations')

@section('content')

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $product->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage product variations, prices, SKUs and stock.
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}"
            class="rounded-lg border px-4 py-2.5 text-sm text-gray-600">
            Back to Products
        </a>
    </div>

    {{-- Add variation --}}
    <div class="rounded-xl border bg-white p-5 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-gray-800">
            Add New Variation
        </h3>

        <form method="POST"
            action="{{ route('admin.products.variants.store', $product) }}"
            class="space-y-5">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-medium">Variation Name</label>
                    <input type="text" name="name"
                        placeholder="Example: 100g"
                        value="{{ old('name') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">SKU</label>
                    <input type="text" name="sku"
                        placeholder="Example: SHB-100"
                        value="{{ old('sku') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                    @error('sku') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Regular Price (₹) *</label>
                    <input type="number" name="price" min="0" step="0.01"
                        required value="{{ old('price') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Sale Price (₹)</label>
                    <input type="number" name="sale_price" min="0" step="0.01"
                        value="{{ old('sale_price') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                </div>

               
<div>
    <label class="mb-1 block text-sm font-medium">
        Stock Quantity *
    </label>

    <input
        type="number"
        name="stock_quantity"
        min="0"
        required
        value="{{ old('stock_quantity', 0) }}"
        class="w-full rounded-lg border px-4 py-2.5"
    >

    @error('stock_quantity')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center pt-7">
    <input type="hidden" name="manage_stock" value="0">

    <label class="flex items-center gap-2 text-sm font-medium">
        <input
            type="checkbox"
            name="manage_stock"
            value="1"
            @checked(old('manage_stock', true))
            class="accent-green-700"
        >
        Enable stock management
    </label>

    @error('manage_stock')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>


                <div>
                    <label class="mb-1 block text-sm font-medium">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ old('sort_order', 0) }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                </div>

            </div>

            <div class="space-y-4">
                <h4 class="font-semibold text-gray-800">Variation Attributes *</h4>

                @forelse($attributes as $attribute)
                    <div class="rounded-lg border p-4">
                        <label class="mb-2 block text-sm font-medium">
                            {{ $attribute->name }}
                        </label>

                        <select name="attribute_values[]"
                            class="w-full rounded-lg border px-4 py-2.5">
                            <option value="">Select {{ $attribute->name }}</option>

                            @foreach($attribute->values as $value)
                                <option value="{{ $value->id }}"
                                    @selected(old('attribute_values.0') == $value->id)>
                                    {{ $value->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @empty
                    <p class="rounded-lg bg-yellow-50 p-3 text-sm text-yellow-700">
                        No active variation attributes found. First create an attribute
                        and enable "Use this attribute for product variations".
                    </p>
                @endforelse

                @error('attribute_values')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="rounded-lg bg-green-700 px-5 py-2.5 text-white hover:bg-green-800">
                + Save Variation
            </button>
        </form>
    </div>

    {{-- Existing variations --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="border-b p-4">
            <h3 class="font-semibold text-gray-800">
                Existing Variations ({{ $product->variants->count() }})
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Variation</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Attributes</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Stock Management</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($product->variants as $variant)
                        <tr>
                            <td class="px-4 py-3 font-medium">
                                {{ $variant->name ?: 'Variation #' . $variant->id }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $variant->sku ?: '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @foreach($variant->attributeValues as $value)
                                    <span class="mr-1 inline-block rounded bg-blue-50 px-2 py-1 text-xs text-blue-700">
                                        {{ $value->value }}
                                    </span>
                                @endforeach
                            </td>

                            <td class="px-4 py-3">
                                ₹{{ number_format((float) $variant->price, 2) }}
                                @if($variant->sale_price)
                                    <p class="text-xs text-green-700">
                                        Sale: ₹{{ number_format((float) $variant->sale_price, 2) }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                {{ $variant->stock_quantity }}
                            </td>
                           <td class="px-4 py-3">
    @if($variant->manage_stock)
        <span class="rounded-full bg-green-100 px-2 py-1 text-xs text-green-700">
            Enabled
        </span>
    @else
        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-600">
            Disabled
        </span>
    @endif
</td>

                            <td class="px-4 py-3">
                              
<div class="flex flex-wrap gap-2">

    {{-- Edit variation --}}
    <details class="relative">
        <summary class="cursor-pointer rounded-lg bg-blue-50 px-3 py-2 text-blue-700">
            Edit
        </summary>

        <div class="relative mt-3 w-full min-w-[280px] max-w-md rounded-xl border bg-white p-4 shadow-xl">
            <form method="POST"
                action="{{ route('admin.products.variants.update', [$product, $variant]) }}"
                class="space-y-3">

                @csrf
                @method('PUT')

                <div>
                    <label class="mb-1 block text-sm font-medium">Variation Name</label>
                    <input type="text" name="name"
                        value="{{ $variant->name }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">SKU</label>
                    <input type="text" name="sku"
                        value="{{ $variant->sku }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Regular Price (₹)</label>
                    <input type="number" name="price" min="0" step="0.01"
                        required value="{{ $variant->price }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Sale Price (₹)</label>
                    <input type="number" name="sale_price" min="0" step="0.01"
                        value="{{ $variant->sale_price }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Stock Quantity</label>
                    <input type="number" name="stock_quantity" min="0"
                        required value="{{ $variant->stock_quantity }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <input type="hidden" name="manage_stock" value="0">

                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="manage_stock" value="1"
                            @checked($variant->manage_stock)
                            class="accent-green-700">
                        Enable stock management
                    </label>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ $variant->sort_order }}"
                        class="w-full rounded-lg border px-3 py-2">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Variation Attributes</label>

                    @foreach($attributes as $attribute)
                        <div class="mb-3">
                            <label class="mb-1 block text-xs text-gray-600">
                                {{ $attribute->name }}
                            </label>

                            <select name="attribute_values[]"
                                required
                                class="w-full rounded-lg border px-3 py-2">

                                <option value="">Select {{ $attribute->name }}</option>

                                @foreach($attribute->values as $value)
                                    <option value="{{ $value->id }}"
                                        @selected($variant->attributeValues->contains('id', $value->id))>
                                        {{ $value->value }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    @endforeach
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-green-700 px-4 py-2 text-white">
                    Update Variation
                </button>

            </form>
        </div>
    </details>

    {{-- Delete variation --}}
    <form method="POST"
        action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}"
        data-confirm="Delete this product variation?">

        @csrf
        @method('DELETE')

        <button type="submit"
            class="rounded-lg bg-red-50 px-3 py-2 text-red-600">
            Delete
        </button>
    </form>

</div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                No variations added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector(
        'form[action="{{ route('admin.products.variants.store', $product) }}"]'
    );

    if (!form) return;

    form.addEventListener('submit', function () {
        form.querySelectorAll('select[name="attribute_values[]"]').forEach(function (select) {
            if (!select.value) {
                select.disabled = true;
            }
        });
    });
});
</script>

@endsection
