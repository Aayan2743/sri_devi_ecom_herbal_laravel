
@extends('telecaller.layouts.app')

@section('title', 'Edit Checkout Draft')
@section('page-heading', 'Edit Checkout Draft')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $getImage = function ($product) {
        $image = $product?->images?->first();

        return $image
            ? Storage::url($image->image_path)
            : asset('images/no-image.png');
    };

    $getPrice = function ($item) {
        return (float) (
            $item->sale_price !== null && $item->sale_price > 0
                ? $item->sale_price
                : $item->price
        );
    };
@endphp

<div class="w-full space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Edit Checkout Draft #{{ $checkout->id }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Modify products, quantities, address and discount.
            </p>
        </div>

        <a href="{{ route('telecaller.checkout.drafts') }}"
           class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">

            <i class="fas fa-arrow-left mr-2"></i>
            Back to Drafts

        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please correct the following:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CUSTOMER INFORMATION --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5">

        <h3 class="mb-4 font-semibold text-gray-800">
            <i class="fas fa-user mr-2 text-indigo-600"></i>
            Customer Information
        </h3>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <p class="text-xs text-gray-500">Customer Name</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $checkout->customer->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Mobile</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $checkout->customer->mobile }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Email</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $checkout->customer->email ?: 'N/A' }}
                </p>
            </div>

        </div>

    </div>

    {{-- GENERATED PAYMENT LINK --}}
    @if(session('payment_link'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <h3 class="font-semibold text-green-800">
                Payment Link Generated Successfully
            </h3>

            <p class="mt-1 text-sm text-green-700">
                Share this link with your customer. It expires after 48 hours.
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                <input
                    type="text"
                    id="paymentLink"
                    value="{{ session('payment_link') }}"
                    readonly
                    class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm"
                >

                <button
                    type="button"
                    onclick="navigator.clipboard.writeText(document.getElementById('paymentLink').value).then(() => alert('Payment link copied!')).catch(() => { document.getElementById('paymentLink').select(); alert('Please copy the selected link.'); })"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    Copy Link
                </button>

                <a
                    href="{{ session('payment_link') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-white"
                >
                    Open Link
                </a>
            </div>
        </div>
    @endif

    {{-- MAIN EDIT FORM --}}
    <form method="POST"
          action="{{ route('telecaller.checkout.drafts.update', $checkout->id) }}"
          id="edit-draft-form">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="items"
               id="checkout-items">

        {{-- ================================================= --}}
        {{-- ADD OTHER PRODUCTS --}}
        {{-- ================================================= --}}

        <div class="rounded-xl border border-gray-200 bg-white">

            <div class="border-b border-gray-200 p-5">

                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-box-open mr-2 text-green-600"></i>
                    Add Other Products
                </h3>

                <p class="mt-1 text-xs text-gray-500">
                    Search products, browse categories and add products or variations.
                </p>

            </div>

            <div class="p-5">

                {{-- CATEGORY FILTER --}}
                <div class="mb-5">

                    <h4 class="mb-3 text-sm font-semibold text-gray-700">
                        Browse Categories
                    </h4>

                    <div class="flex gap-3 overflow-x-auto pb-3"
                         id="edit-category-filter"
                         style="scrollbar-width: thin;">

                        <button type="button"
                                class="edit-category min-w-[130px] shrink-0 rounded-xl border-2 border-indigo-600 bg-indigo-50 p-3 text-left"
                                data-category="all">

                            <span class="block text-sm font-semibold text-gray-800">
                                All Products
                            </span>

                            <span class="mt-2 block text-xs text-gray-500">
                                {{ $products->count() }} Products
                            </span>

                        </button>

                        @foreach($categories as $category)

                            <button type="button"
                                    class="edit-category min-w-[130px] shrink-0 rounded-xl border border-gray-200 bg-white p-3 text-left hover:border-indigo-400"
                                    data-category="{{ $category->id }}">

                                <span class="block text-sm font-semibold text-gray-800">
                                    {{ $category->name }}
                                </span>

                                <span class="mt-2 block text-xs text-gray-500">
                                    {{ $category->products_count }} Products
                                </span>

                            </button>

                        @endforeach

                    </div>

                </div>

                {{-- PRODUCT SEARCH --}}
                <div class="mb-5">

                    <input type="text"
                           id="edit-product-search"
                           placeholder="Search product name or SKU..."
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                </div>

                {{-- PRODUCT GRID --}}
                <div id="edit-product-catalogue"
                     class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    @forelse($products as $product)

                        @php
                            $image = $getImage($product);
                            $variants = $product->variants;
                            $hasVariants = $variants->isNotEmpty();
                            $price = $getPrice($product);

                            $available = !$product->manage_stock ||
                                $product->stock_quantity > 0;
                        @endphp

                        <div class="edit-product-card rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 hover:shadow-sm"
                             data-category="{{ $product->category_id }}"
                             data-search="{{ strtolower($product->name.' '.$product->sku) }}"
                             data-product-id="{{ $product->id }}"
                             data-name="{{ $product->name }}"
                             data-sku="{{ $product->sku ?? '' }}"
                             data-image="{{ $image }}">

                            {{-- PRODUCT DETAILS --}}
                            <div class="flex items-center gap-3">

                                <img src="{{ $image }}"
                                     alt="{{ $product->name }}"
                                     class="h-20 w-20 rounded-lg border object-cover"
                                     loading="lazy">

                                <div class="min-w-0 flex-1">

                                    <h4 class="font-semibold text-gray-800">
                                        {{ $product->name }}
                                    </h4>

                                    <p class="text-xs text-gray-500">
                                        SKU: {{ $product->sku ?? 'N/A' }}
                                    </p>

                                    @if(!$hasVariants)

                                        <p class="mt-2 font-semibold text-gray-800">
                                            ₹{{ number_format($price, 2) }}
                                        </p>

                                        @if($product->manage_stock)

                                            <span class="mt-2 inline-flex rounded-full px-2 py-1 text-xs
                                                {{ $product->stock_quantity > 0
                                                    ? 'bg-green-100 text-green-700'
                                                    : 'bg-red-100 text-red-700' }}">

                                                Stock: {{ $product->stock_quantity }}

                                            </span>

                                        @else

                                            <span class="mt-2 inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-600">
                                                Stock not managed
                                            </span>

                                        @endif

                                    @else

                                        <span class="mt-2 inline-block rounded bg-indigo-50 px-2 py-1 text-xs text-indigo-600">
                                            {{ $variants->count() }} Variations
                                        </span>

                                    @endif

                                </div>

                            </div>

                            {{-- VARIABLE PRODUCT --}}
                            @if($hasVariants)

                                <div class="mt-4">

                                    <label class="text-xs font-medium text-gray-600">
                                        Select Variation
                                    </label>

                                    <select class="edit-variation mt-1 w-full rounded-lg border-gray-300 text-sm">

                                        <option value="">
                                            Choose variation
                                        </option>

                                        @foreach($variants as $variant)

                                            <option value="{{ $variant->id }}"
                                                    data-name="{{ $variant->name }}"
                                                    data-sku="{{ $variant->sku }}"
                                                    data-price="{{ $getPrice($variant) }}"
                                                    data-stock="{{ $variant->stock_quantity }}"
                                                    data-manage-stock="{{ $variant->manage_stock ? 1 : 0 }}"
                                                    @disabled(!$variant->is_active || ($variant->manage_stock && $variant->stock_quantity <= 0))>

                                                {{ $variant->name }}
                                                - ₹{{ number_format($getPrice($variant), 2) }}

                                                @if($variant->manage_stock)
                                                    (Stock: {{ $variant->stock_quantity }})
                                                @else
                                                    (Stock not managed)
                                                @endif

                                            </option>

                                        @endforeach

                                    </select>

                                    <p class="edit-variation-info mt-2 text-xs text-gray-500">
                                        Select a variation to view price and stock.
                                    </p>

                                    <button type="button"
                                            class="add-edit-variation mt-3 w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                            disabled>

                                        <i class="fas fa-plus mr-1"></i>
                                        Add Variation

                                    </button>

                                </div>

                            @else

                                {{-- SIMPLE PRODUCT --}}
                                <button type="button"
                                        class="add-edit-simple mt-4 w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                        data-price="{{ $price }}"
                                        @disabled(!$available)>

                                    <i class="fas fa-plus mr-1"></i>
                                    Add Product

                                </button>

                            @endif

                        </div>

                    @empty

                        <p class="text-sm text-gray-500">
                            No active products available.
                        </p>

                    @endforelse

                </div>

                <p id="edit-no-products"
                   class="hidden py-5 text-center text-sm text-gray-500">

                    No matching products found.

                </p>

            </div>

        </div>

        {{-- ================================================= --}}
        {{-- SELECTED CHECKOUT PRODUCTS --}}
        {{-- ================================================= --}}

        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-clipboard-list mr-2 text-indigo-600"></i>
                    Selected Checkout Products
                </h3>

                <span id="item-count"
                      class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                    {{ $checkout->items->count() }} items
                </span>

            </div>

            <div id="items-container" class="space-y-4">

                @foreach($checkout->items as $item)

                    <div class="draft-item flex flex-wrap items-center gap-3 border-b border-gray-100 pb-4 last:border-0"
                         data-product-id="{{ $item->product_id }}"
                         data-variant-id="{{ $item->product_variant_id ?? '' }}"
                         data-source="{{ $item->source }}"
                         data-unit-price="{{ $item->unit_price }}">

                        {{-- PRODUCT DETAILS --}}
                        <div class="min-w-0 flex-1">

                            <p class="font-semibold text-gray-800">
                                {{ $item->product_name }}
                            </p>

                            @if($item->variant_name)

                                <p class="text-xs text-indigo-600">
                                    {{ $item->variant_name }}
                                </p>

                            @else

                                <p class="text-xs text-gray-500">
                                    Simple Product
                                </p>

                            @endif

                            <p class="text-xs text-gray-500">
                                SKU: {{ $item->sku ?? 'N/A' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                ₹{{ number_format($item->unit_price, 2) }} each
                            </p>

                        </div>

                        {{-- QUANTITY --}}
                        <div>

                            <label class="mb-1 block text-xs text-gray-500">
                                Quantity
                            </label>

                            <input type="number"
                                   class="item-quantity w-24 rounded-lg border-gray-300 text-sm"
                                   min="1"
                                   max="999"
                                   value="{{ $item->quantity }}">

                        </div>

                        {{-- LINE TOTAL --}}
                        <div class="min-w-[100px] text-right">

                            <p class="text-xs text-gray-500">
                                Line Total
                            </p>

                            <p class="line-total font-semibold text-gray-800">
                                ₹{{ number_format($item->line_total, 2) }}
                            </p>

                        </div>

                        {{-- REMOVE --}}
                        <button type="button"
                                class="remove-item rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100">

                            <i class="fas fa-trash mr-1"></i>
                            Remove

                        </button>

                    </div>

                @endforeach

            </div>

            <div id="empty-items-message"
                 class="{{ $checkout->items->isEmpty() ? '' : 'hidden' }} py-5 text-center text-sm text-gray-500">

                No products selected. Please add products from the catalogue.

            </div>

        </div>

        {{-- ================================================= --}}
        {{-- CUSTOMER ADDRESS --}}
        {{-- ================================================= --}}

        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">

            <h3 class="mb-4 font-semibold text-gray-800">
                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                Customer Addresses
            </h3>

            @forelse($addresses as $address)

                <label class="mb-3 flex cursor-pointer gap-3 rounded-lg border p-4 transition hover:border-indigo-400 hover:bg-gray-50 last:mb-0">

                    <input type="radio"
                           name="address_id"
                           value="{{ $address->id }}"
                           class="mt-1 h-4 w-4 text-indigo-600"
                           @checked($checkout->address_id == $address->id)>

                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center justify-between gap-2">

                            <p class="font-semibold text-gray-800">
                                {{ $address->name }}

                                @if($address->is_default)

                                    <span class="ml-2 rounded bg-green-100 px-2 py-1 text-xs text-green-700">
                                        Default
                                    </span>

                                @endif
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $address->mobile }}
                            </p>

                        </div>

                        <p class="mt-2 text-sm text-gray-600">
                            {{ $address->address_line1 }}
                            {{ $address->address_line2 }}
                            {{ $address->landmark }}
                        </p>

                        <p class="text-sm text-gray-600">
                            {{ $address->city }},
                            {{ $address->state }} -
                            {{ $address->pincode }}
                        </p>

                    </div>

                </label>

            @empty

                <p class="text-sm text-gray-500">
                    No saved addresses found.
                </p>

            @endforelse

        </div>

        {{-- ================================================= --}}
        {{-- DISCOUNT AND TOTAL --}}
        {{-- ================================================= --}}

        <div class="mt-6 rounded-xl border border-gray-200 bg-white p-5">

            <h3 class="mb-4 font-semibold text-gray-800">
                Checkout Summary
            </h3>

            <div class="flex items-center justify-between">

                <span class="font-medium text-gray-600">
                    Subtotal
                </span>

                <span id="subtotal"
                      class="text-xl font-bold text-gray-900">
                    ₹0.00
                </span>

            </div>

            {{-- SPECIAL DISCOUNT --}}
            <div class="mt-5 max-w-sm">

                <label for="special_discount"
                       class="mb-1 block text-sm font-semibold text-gray-700">

                    Special Discount Amount (₹)

                </label>

                <input type="number"
                       id="special_discount"
                       name="special_discount"
                       min="0"
                       step="0.01"
                       value="{{ old('special_discount', $checkout->discount) }}"
                       placeholder="Enter discount amount"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                <p id="discount-error"
                   class="mt-1 hidden text-xs text-red-600">

                    Discount cannot be greater than subtotal.

                </p>

            </div>

            {{-- DISCOUNT --}}
            <div class="mt-5 flex items-center justify-between">

                <span class="font-medium text-gray-600">
                    Special Discount
                </span>

                <span id="discount"
                      class="font-semibold text-red-600">
                    -₹0.00
                </span>

            </div>

            {{-- TOTAL --}}
            <div class="mt-4 flex items-center justify-between border-t pt-4">

                <span class="font-semibold text-gray-800">
                    Estimated Total
                </span>

                <span id="total"
                      class="text-2xl font-bold text-indigo-700">
                    ₹0.00
                </span>

            </div>

            <p class="mt-3 text-xs text-gray-400">
                Prices are recalculated and validated by the server when you update this draft.
            </p>

        </div>

        {{-- ================================================= --}}
        {{-- FORM ACTIONS --}}
        {{-- ================================================= --}}

        <div class="flex flex-wrap justify-end gap-3">

            <a href="{{ route('telecaller.checkout.drafts') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">

                Cancel

            </a>

            <button type="submit"
                    id="update-draft-button"
                    class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                <i class="fas fa-save mr-2"></i>
                Update Draft

            </button>

            <button
                type="submit"
                form="generate-payment-link-form"
                class="rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700"
            >
                <i class="fas fa-link mr-2"></i>
                Generate Payment Link
            </button>

        </div>

    </form>

    {{-- Separate form: must stay OUTSIDE the draft update form. --}}
    <form
        id="generate-payment-link-form"
        action="{{ route('telecaller.checkout.drafts.payment-link', $checkout->id) }}"
        method="POST"
        class="hidden"
    >
        @csrf
    </form>

</div>

{{-- ===================================================== --}}
{{-- JAVASCRIPT --}}
{{-- ===================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('edit-draft-form');
    const container = document.getElementById('items-container');
    const itemsInput = document.getElementById('checkout-items');
    const discountInput = document.getElementById('special_discount');

    const subtotalElement = document.getElementById('subtotal');
    const discountElement = document.getElementById('discount');
    const totalElement = document.getElementById('total');
    const countElement = document.getElementById('item-count');
    const emptyMessage = document.getElementById('empty-items-message');
    const discountError = document.getElementById('discount-error');

    const money = value => '₹' + Number(value).toFixed(2);

    // ==========================================
    // GET CURRENT ITEMS
    // ==========================================

    function getRows() {
        return Array.from(container.querySelectorAll('.draft-item'));
    }

    // ==========================================
    // UPDATE TOTALS
    // ==========================================

    function updateTotals() {

        let subtotal = 0;

        getRows().forEach(row => {

            const quantityInput = row.querySelector('.item-quantity');

            const quantity = Math.max(
                1,
                Math.min(999, parseInt(quantityInput.value) || 1)
            );

            quantityInput.value = quantity;

            const unitPrice = Number(row.dataset.unitPrice) || 0;

            const lineTotal = unitPrice * quantity;

            row.querySelector('.line-total').textContent = money(lineTotal);

            subtotal += lineTotal;

        });

        let discount = Math.max(0, Number(discountInput.value) || 0);

        const invalidDiscount = discount > subtotal;

        if (invalidDiscount) {

            discount = subtotal;
            discountError.classList.remove('hidden');

        } else {

            discountError.classList.add('hidden');

        }

        subtotalElement.textContent = money(subtotal);
        discountElement.textContent = '-' + money(discount);
        totalElement.textContent = money(subtotal - discount);

        countElement.textContent = getRows().length + ' items';

        emptyMessage.classList.toggle('hidden', getRows().length > 0);

    }

    // ==========================================
    // CREATE PRODUCT ROW
    // ==========================================

    function addItem(product, variant = null) {

        const productId = String(product.id);
        const variantId = variant ? String(variant.id) : '';

        // Prevent duplicate products / variations.
        const existing = getRows().find(row =>
            row.dataset.productId === productId &&
            row.dataset.variantId === variantId
        );

        if (existing) {

            const quantityInput = existing.querySelector('.item-quantity');

            quantityInput.value = Math.min(
                999,
                Number(quantityInput.value) + 1
            );

            updateTotals();

            alert('Product already exists. Quantity increased.');

            return;

        }

        const price = Number(variant ? variant.price : product.price);

        const row = document.createElement('div');

        row.className =
            'draft-item flex flex-wrap items-center gap-3 border-b border-gray-100 pb-4 last:border-0';

        row.dataset.productId = productId;
        row.dataset.variantId = variantId;
        row.dataset.source = 'manual';
        row.dataset.unitPrice = price;

        // Product details
        const details = document.createElement('div');

        details.className = 'min-w-0 flex-1';

        const name = document.createElement('p');

        name.className = 'font-semibold text-gray-800';
        name.textContent = product.name;

        const variation = document.createElement('p');

        variation.className = 'text-xs text-indigo-600';
        variation.textContent = variant ? variant.name : 'Simple Product';

        const sku = document.createElement('p');

        sku.className = 'text-xs text-gray-500';
        sku.textContent = 'SKU: ' + (
            variant?.sku || product.sku || 'N/A'
        );

        const unitPrice = document.createElement('p');

        unitPrice.className = 'mt-1 text-xs text-gray-500';
        unitPrice.textContent = money(price) + ' each';

        details.append(name, variation, sku, unitPrice);

        // Quantity
        const quantityBox = document.createElement('div');

        const quantityLabel = document.createElement('label');

        quantityLabel.className = 'mb-1 block text-xs text-gray-500';
        quantityLabel.textContent = 'Quantity';

        const quantityInput = document.createElement('input');

        quantityInput.type = 'number';
        quantityInput.min = '1';
        quantityInput.max = '999';
        quantityInput.value = '1';

        quantityInput.className =
            'item-quantity w-24 rounded-lg border-gray-300 text-sm';

        quantityBox.append(quantityLabel, quantityInput);

        // Line total
        const priceBox = document.createElement('div');

        priceBox.className = 'min-w-[100px] text-right';

        const lineLabel = document.createElement('p');

        lineLabel.className = 'text-xs text-gray-500';
        lineLabel.textContent = 'Line Total';

        const lineTotal = document.createElement('p');

        lineTotal.className = 'line-total font-semibold text-gray-800';
        lineTotal.textContent = money(price);

        priceBox.append(lineLabel, lineTotal);

        // Remove button
        const removeButton = document.createElement('button');

        removeButton.type = 'button';

        removeButton.className =
            'remove-item rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100';

        removeButton.innerHTML =
            '<i class="fas fa-trash mr-1"></i> Remove';

        row.append(details, quantityBox, priceBox, removeButton);

        container.appendChild(row);

        updateTotals();

    }

    // ==========================================
    // QUANTITY CHANGE
    // ==========================================

    container.addEventListener('input', function (event) {

        if (event.target.matches('.item-quantity')) {
            updateTotals();
        }

    });

    // ==========================================
    // REMOVE PRODUCT
    // ==========================================

    container.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-item');

        if (!button) return;

        button.closest('.draft-item').remove();

        updateTotals();

    });

    // ==========================================
    // ADD SIMPLE PRODUCT
    // ==========================================

    document.querySelectorAll('.add-edit-simple').forEach(button => {

        button.addEventListener('click', function () {

            const card = this.closest('.edit-product-card');

            if (!card) return;

            addItem({

                id: card.dataset.productId,

                name: card.dataset.name,

                sku: card.dataset.sku,

                price: this.dataset.price

            });

        });

    });

    // ==========================================
    // VARIATION CHANGE
    // ==========================================

    document.querySelectorAll('.edit-variation').forEach(select => {

        select.addEventListener('change', function () {

            const card = this.closest('.edit-product-card');

            const option = this.options[this.selectedIndex];

            const button = card.querySelector('.add-edit-variation');

            const info = card.querySelector('.edit-variation-info');

            if (!option || !option.value) {

                button.disabled = true;

                info.textContent =
                    'Select a variation to view price and stock.';

                return;

            }

            const price = Number(option.dataset.price) || 0;

            const stock = Number(option.dataset.stock) || 0;

            const manageStock =
                option.dataset.manageStock === '1';

            const unavailable =
                option.disabled || (manageStock && stock <= 0);

            button.disabled = unavailable;

            info.textContent =
                'Price: ' + money(price) + ' | ' +
                (manageStock
                    ? 'Available stock: ' + stock
                    : 'Stock not managed');

        });

    });

    // ==========================================
    // ADD VARIATION
    // ==========================================

    document.querySelectorAll('.add-edit-variation').forEach(button => {

        button.addEventListener('click', function () {

            const card = this.closest('.edit-product-card');

            const select = card.querySelector('.edit-variation');

            const option = select.options[select.selectedIndex];

            if (!option || !option.value || option.disabled) {

                alert('Please select an available variation.');

                return;

            }

            const manageStock =
                option.dataset.manageStock === '1';

            const stock = Number(option.dataset.stock) || 0;

            if (manageStock && stock <= 0) {

                alert('This variation is out of stock.');

                return;

            }

            addItem({

                id: card.dataset.productId,

                name: card.dataset.name,

                sku: card.dataset.sku

            }, {

                id: option.value,

                name: option.dataset.name,

                sku: option.dataset.sku,

                price: option.dataset.price

            });

            card.querySelector('.edit-variation-info').textContent =
                option.dataset.name + ' selected.';

        });

    });

    // ==========================================
    // PRODUCT SEARCH AND CATEGORY FILTER
    // ==========================================

    const searchInput =
        document.getElementById('edit-product-search');

    const productCards =
        document.querySelectorAll('.edit-product-card');

    const categoryButtons =
        document.querySelectorAll('.edit-category');

    const noProducts =
        document.getElementById('edit-no-products');

    let selectedCategory = 'all';

    function filterProducts() {

        const search = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        productCards.forEach(card => {

            const category = card.dataset.category || '';

            const searchText = card.dataset.search || '';

            const categoryMatch =
                selectedCategory === 'all' ||
                category === selectedCategory;

            const searchMatch =
                searchText.includes(search);

            const visible = categoryMatch && searchMatch;

            card.classList.toggle('hidden', !visible);

            if (visible) visibleCount++;

        });

        noProducts.classList.toggle('hidden', visibleCount > 0);

    }

    searchInput.addEventListener('input', filterProducts);

    categoryButtons.forEach(button => {

        button.addEventListener('click', function () {

            selectedCategory = this.dataset.category;

            categoryButtons.forEach(item => {

                item.classList.remove(
                    'border-2',
                    'border-indigo-600',
                    'bg-indigo-50'
                );

                item.classList.add(
                    'border',
                    'border-gray-200',
                    'bg-white'
                );

            });

            this.classList.remove(
                'border',
                'border-gray-200',
                'bg-white'
            );

            this.classList.add(
                'border-2',
                'border-indigo-600',
                'bg-indigo-50'
            );

            filterProducts();

        });

    });

    // ==========================================
    // DISCOUNT CHANGE
    // ==========================================

    discountInput.addEventListener('input', updateTotals);

    // ==========================================
    // FORM SUBMISSION
    // ==========================================

    form.addEventListener('submit', function (event) {

        const rows = getRows();

        if (!rows.length) {

            event.preventDefault();

            alert('Please add at least one product.');

            return;

        }

        const subtotal = rows.reduce((sum, row) => {

            const quantity =
                Number(row.querySelector('.item-quantity').value);

            return sum +
                (Number(row.dataset.unitPrice) * quantity);

        }, 0);

        const discount =
            Math.max(0, Number(discountInput.value) || 0);

        if (discount > subtotal) {

            event.preventDefault();

            discountError.classList.remove('hidden');

            alert('Discount cannot be greater than subtotal.');

            return;

        }

        // Build item data for Laravel.
        const items = rows.map(row => ({

            product_id: Number(row.dataset.productId),

            product_variant_id: row.dataset.variantId
                ? Number(row.dataset.variantId)
                : null,

            quantity: Number(
                row.querySelector('.item-quantity').value
            ),

            source: row.dataset.source || 'manual'

        }));

        itemsInput.value = JSON.stringify(items);

    });

    // Initial calculation using saved draft products.
    updateTotals();

});
</script>

@endsection
