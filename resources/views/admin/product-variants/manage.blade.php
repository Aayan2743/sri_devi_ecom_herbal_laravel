
@extends('admin.layouts.app')

@section('title', 'Manage Product Variations')
@section('page-heading', 'Product Variations')

@section('content')


<style>
    .variation-page { color:#24352e; }
    .variation-page > div:first-child { position:relative; overflow:hidden; padding:28px 30px; border:1px solid #dce9df; border-radius:22px; background:linear-gradient(115deg,#f4faf5 0%,#ffffff 62%,#edf6ef 100%); box-shadow:0 8px 28px rgba(27,67,43,.055); }
    .variation-page > div:first-child h2 { color:#173d2b; font-size:clamp(1.35rem,2vw,1.8rem); letter-spacing:-.035em; }
    .variation-page > div:first-child p { color:#718278; }
    .variation-page a[href*="products"] { display:inline-flex; align-items:center; gap:9px; border:1px solid #d6e5d9; border-radius:12px; background:#fff; padding:11px 16px; color:#315c40; font-weight:600; box-shadow:0 2px 5px rgba(30,70,44,.04); transition:.2s ease; }
    .variation-page a[href*="products"]:hover { background:#edf7ef; border-color:#a9cbb1; transform:translateY(-1px); }
    .variation-page .rounded-xl.border.bg-white,
    .variation-page .overflow-hidden.rounded-xl.border.bg-white { border:1px solid #e3ebe5 !important; border-radius:19px !important; background:#fff; box-shadow:0 8px 26px rgba(24,55,37,.055) !important; }
    .variation-page h3 { color:#1d3b2b; font-size:1.08rem; letter-spacing:-.015em; }
    .variation-page h4 { color:#315b40; }
    .variation-page label { color:#43564a; font-weight:600; font-size:.82rem; }
    .variation-page input:not([type=checkbox]):not([type=hidden]),
    .variation-page select { width:100%; min-height:45px; border:1px solid #dce6de !important; border-radius:11px !important; background:#fbfdfb; padding:10px 13px; color:#263a2e; font-size:.875rem; outline:none; transition:border-color .18s,box-shadow .18s,background .18s; }
    .variation-page input:focus, .variation-page select:focus { border-color:#6eaa7d !important; background:#fff; box-shadow:0 0 0 4px rgba(83,153,101,.12) !important; }
    .variation-page input::placeholder { color:#a1ada5; }
    .variation-page input[type=checkbox] { width:17px; height:17px; accent-color:#287448; }
    .variation-page form.space-y-5 > .grid { gap:19px 22px; }
    .variation-page form.space-y-5 > .space-y-4 > div { border:1px solid #e4ece5 !important; border-radius:13px !important; background:#f9fcf9; padding:16px; }
    .variation-page button[type=submit] { border:0; border-radius:11px; background:linear-gradient(135deg,#23683d,#348653); padding:12px 20px; color:#fff; font-size:.875rem; font-weight:700; box-shadow:0 5px 12px rgba(35,104,61,.18); transition:.2s ease; }
    .variation-page button[type=submit]:hover { background:linear-gradient(135deg,#1d5834,#2b7548); transform:translateY(-1px); box-shadow:0 7px 16px rgba(35,104,61,.22); }
    .variation-page .border-b.p-4 { display:flex; align-items:center; justify-content:space-between; padding:20px 22px; border-color:#e8eee9; background:linear-gradient(90deg,#fbfdfb,#fff); }
    .variation-page table { min-width:850px; border-collapse:separate; border-spacing:0; }
    .variation-page thead { background:#f4f8f4 !important; }
    .variation-page thead th { padding:15px 17px; color:#637568; font-size:.7rem; font-weight:800; letter-spacing:.065em; text-transform:uppercase; white-space:nowrap; }
    .variation-page tbody tr { transition:background .16s ease; }
    .variation-page tbody tr:hover { background:#f8fbf8; }
    .variation-page tbody td { padding:16px 17px; border-color:#edf1ed; color:#536358; vertical-align:middle; }
    .variation-page tbody td:first-child { color:#263e30; font-weight:700; }
    .variation-page tbody td span.rounded { border:1px solid #dcebe0; border-radius:7px; background:#f0f7f1; color:#39704b; padding:5px 9px; font-weight:600; }
    .variation-page details summary { display:inline-flex; align-items:center; border:1px solid #dce9df; border-radius:9px; background:#f1f7f2; padding:8px 12px; color:#326344; font-size:.78rem; font-weight:700; list-style:none; }
    .variation-page details summary::-webkit-details-marker { display:none; }
    .variation-page details[open] summary { background:#e7f2e9; }
    .variation-page details > div { z-index:30; border:1px solid #dce8df !important; border-radius:15px !important; box-shadow:0 18px 45px rgba(20,48,31,.16) !important; }
    .variation-page form[data-confirm] button { border:1px solid #f2dada; border-radius:9px; background:#fff6f5; padding:8px 12px; color:#b34b43; font-size:.78rem; font-weight:700; transition:.18s; }
    .variation-page form[data-confirm] button:hover { background:#fdebea; }
    .variation-page .text-red-600 { color:#c44e48; }
    .variation-page .bg-yellow-50 { border:1px solid #f0e2b8; border-radius:12px; background:#fffaf0; }
    @media(max-width:640px) {
        .variation-page > div:first-child { padding:21px 18px; border-radius:17px; }
        .variation-page .rounded-xl.border.bg-white { padding:17px !important; }
        .variation-page .border-b.p-4 { padding:16px; }
    }
</style>


<div class="variation-page space-y-7">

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
