
@extends('telecaller.layouts.app')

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

<form id="checkout-draft-form"
      action="{{ route('telecaller.checkout.drafts.store') }}"
      method="POST">

    @csrf

    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
    <input type="hidden" name="items" id="checkout-items" value="[]">

    <div class="space-y-6" id="checkout-builder">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Create Customer Checkout
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Prepare checkout for {{ $customer->name }}
            </p>
        </div>

        <a href="{{ route('telecaller.customers.show', $customer->id) }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Customer
        </a>
    </div>

    {{-- CUSTOMER INFORMATION --}}
    <div class="rounded-xl border bg-white p-5">
        <h3 class="mb-4 font-semibold text-gray-800">Customer Information</h3>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-gray-500">Name</p>
                <p class="mt-1 font-medium">{{ $customer->name }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Mobile</p>
                <p class="mt-1 font-medium">{{ $customer->mobile }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Email</p>
                <p class="mt-1 font-medium">{{ $customer->email ?: 'N/A' }}</p>
            </div>
        </div>
    </div>


    {{-- ==================================================
         CUSTOMER CART
    =================================================== --}}

    <details open class="rounded-xl border bg-white group">

        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
            <div class="flex flex-1 items-center justify-between gap-2">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-shopping-cart mr-2 text-indigo-600"></i>
                    Customer Cart
                </h3>

                <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs text-indigo-700">
                    {{ $cartItems->count() }} items
                </span>
            </div>

            <i class="fas fa-chevron-down text-gray-500 transition-transform group-open:rotate-180"></i>
        </summary>

        <div class="border-t px-5">

            @forelse($cartItems as $item)

                @if($item->product)

                    @php
                        $product = $item->product;
                        $variant = $item->variant;
                        $price = $variant ? $getPrice($variant) : (float) $item->unit_price;
                        $image = $getImage($product);

                        $available = $product->is_active &&
                            (!$variant || $variant->is_active) &&
                            (!$variant || !$variant->manage_stock || $variant->stock_quantity > 0) &&
                            ($variant || !$product->manage_stock || $product->stock_quantity > 0);
                    @endphp

                    <div class="flex flex-col gap-4 border-b py-4 last:border-0 sm:flex-row sm:items-center">

                        <div class="flex flex-1 items-center gap-3">
                            <img src="{{ $image }}"
                                 alt="{{ $product->name }}"
                                 class="h-20 w-20 rounded-lg border object-cover"
                                 loading="lazy">

                            <div>
                                <p class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    SKU: {{ $variant?->sku ?? $product->sku ?? 'N/A' }}
                                </p>

                                @if($variant)
                                    <p class="mt-1 text-sm text-indigo-600">
                                        Variation: {{ $variant->name }}
                                    </p>
                                @endif

                                @if(!$available)
                                    <p class="mt-1 text-xs text-red-600">
                                        Currently unavailable
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:justify-end">

                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox"
                                       class="checkout-product h-4 w-4"
                                       data-id="cart-{{ $item->id }}"
                                       data-product-id="{{ $product->id }}"
                                       data-variant-id="{{ $variant?->id ?? '' }}"
                                       data-name="{{ $product->name }}"
                                       data-variant-name="{{ $variant?->name ?? '' }}"
                                       data-sku="{{ $variant?->sku ?? $product->sku ?? '' }}"
                                       data-price="{{ $price }}"
                                       data-image="{{ $image }}"
                                       data-source="cart"
                                       data-quantity="{{ $item->quantity }}"
                                       @disabled(!$available)>
                                Select
                            </label>

                            <div class="text-right">
                                <p class="font-semibold">
                                    ₹{{ number_format($price, 2) }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Qty: {{ $item->quantity }}
                                </p>
                            </div>

                        </div>
                    </div>

                @endif

            @empty

                <p class="py-6 text-center text-sm text-gray-500">
                    Customer cart is empty.
                </p>

            @endforelse

        </div>
    </details>


    {{-- ==================================================
         CUSTOMER WISHLIST
    =================================================== --}}

    <details class="rounded-xl border bg-white group">

        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
            <div class="flex flex-1 items-center justify-between gap-2">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-heart mr-2 text-pink-600"></i>
                    Customer Wishlist
                </h3>

                <span class="rounded-full bg-pink-100 px-3 py-1 text-xs text-pink-700">
                    {{ $wishlistItems->count() }} items
                </span>
            </div>

            <i class="fas fa-chevron-down text-gray-500 transition-transform group-open:rotate-180"></i>
        </summary>

        <div class="border-t px-5">

            @forelse($wishlistItems as $item)

                @if($item->product)

                    @php
                        $product = $item->product;
                        $image = $getImage($product);
                        $variants = $product->variants;
                        $hasVariants = $variants->isNotEmpty();
                        $price = $getPrice($product);

                        $available = $product->is_active &&
                            ($hasVariants ||
                                !$product->manage_stock ||
                                $product->stock_quantity > 0);
                    @endphp

                    <div class="checkout-card border-b py-4 last:border-0">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                            <img src="{{ $image }}"
                                 alt="{{ $product->name }}"
                                 class="h-20 w-20 rounded-lg border object-cover"
                                 loading="lazy">

                            <div class="min-w-0 flex-1">

                                <p class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    SKU: {{ $product->sku ?? 'N/A' }}
                                </p>

                                @if($hasVariants)

                                    <label class="mt-3 block text-xs font-medium text-gray-600">
                                        Select Variation
                                    </label>

                                    <select class="variation-select mt-1 w-full rounded-lg border-gray-300 text-sm sm:max-w-sm">

                                        <option value="">Choose variation</option>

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

                                    <p class="variation-info mt-2 text-xs text-gray-500">
                                        Select a variation to view price and stock.
                                    </p>

                                    <button type="button"
                                            class="add-variation-btn mt-3 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                            data-source="wishlist"
                                            disabled>
                                        <i class="fas fa-plus mr-1"></i> Add Variation
                                    </button>

                                    <div class="variation-items hidden"></div>

                                @else

                                    <p class="mt-2 font-semibold">
                                        ₹{{ number_format($price, 2) }}
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        {{ $product->manage_stock
                                            ? 'Stock: '.$product->stock_quantity
                                            : 'Stock not managed' }}
                                    </p>

                                @endif

                            </div>

                            <div class="flex items-center">
                                <input type="checkbox"
                                       class="checkout-product hidden"
                                       data-id="wishlist-{{ $item->id }}"
                                       data-product-id="{{ $product->id }}"
                                       data-variant-id=""
                                       data-name="{{ $product->name }}"
                                       data-variant-name=""
                                       data-sku="{{ $product->sku ?? '' }}"
                                       data-price="{{ $price }}"
                                       data-image="{{ $image }}"
                                       data-source="wishlist"
                                       data-quantity="1"
                                       @disabled(!$available || $hasVariants)>

                                @if(!$hasVariants)
                                    <button type="button"
                                            class="add-simple-product-btn rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                            @disabled(!$available)>
                                        <i class="fas fa-plus mr-1"></i> Add Product
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>

                @endif

            @empty

                <p class="py-6 text-center text-sm text-gray-500">
                    Customer wishlist is empty.
                </p>

            @endforelse

        </div>
    </details>


    {{-- ==================================================
         ADD OTHER PRODUCTS
    =================================================== --}}

    <details class="rounded-xl border bg-white group">

        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
            <div class="flex flex-1 items-center justify-between gap-2">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-box-open mr-2 text-green-600"></i>
                    Add Other Products
                </h3>

                <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                    {{ $products->count() }} products
                </span>
            </div>

            <i class="fas fa-chevron-down text-gray-500 transition-transform group-open:rotate-180"></i>
        </summary>

        <div class="border-t p-5">

            {{-- HORIZONTAL CATEGORY CARDS --}}
            <div class="mb-5">

                <h4 class="mb-3 text-sm font-semibold text-gray-700">
                    Browse Categories
                </h4>

                <div class="flex gap-3 overflow-x-auto pb-3"
                     id="category-filter"
                     style="scrollbar-width: thin;">

                    <button type="button"
                            class="category-card min-w-[130px] shrink-0 rounded-xl border-2 border-indigo-600 bg-indigo-50 p-3 text-left"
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
                                class="category-card min-w-[130px] shrink-0 rounded-xl border border-gray-200 bg-white p-3 text-left transition hover:border-indigo-400"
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
                       id="product-search"
                       placeholder="Search product name or SKU..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            {{-- PRODUCT GRID --}}
            <div id="product-catalogue"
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

                    <div class="product-card rounded-xl border p-4"
                         data-category="{{ $product->category_id }}"
                         data-search="{{ strtolower($product->name.' '.$product->sku) }}">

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

                        {{-- VARIATION SELECT --}}
                        @if($hasVariants)

                            <div class="mt-4">

                                <label class="text-xs font-medium text-gray-600">
                                    Select Variation
                                </label>

                                <select class="variation-select mt-1 w-full rounded-lg border-gray-300 text-sm">

                                    <option value="">Choose variation</option>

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

                                <p class="variation-info mt-2 text-xs text-gray-500">
                                    Select a variation to view price and stock.
                                </p>

                                <button type="button"
                                        class="add-variation-btn mt-3 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                        data-source="manual"
                                        disabled>
                                    <i class="fas fa-plus mr-1"></i> Add Variation
                                </button>

                                <div class="variation-items hidden"></div>

                            </div>

                        @endif

                        {{-- PRODUCT SELECTION --}}
                        <div class="mt-4 flex items-center justify-between border-t pt-3">

                            <span class="text-xs text-gray-500">
                                {{ $hasVariants ? 'Variable Product' : 'Simple Product' }}
                            </span>

                            <input type="checkbox"
                                   class="checkout-product hidden"
                                   data-id="product-{{ $product->id }}"
                                   data-product-id="{{ $product->id }}"
                                   data-variant-id=""
                                   data-name="{{ $product->name }}"
                                   data-variant-name=""
                                   data-sku="{{ $product->sku ?? '' }}"
                                   data-price="{{ $price }}"
                                   data-image="{{ $image }}"
                                   data-source="manual"
                                   data-quantity="1"
                                   @disabled($hasVariants || !$available)>

                            @if(!$hasVariants)
                                <button type="button"
                                        class="add-simple-product-btn rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                        @disabled(!$available)>
                                    <i class="fas fa-plus mr-1"></i> Add Product
                                </button>
                            @endif

                        </div>

                    </div>

                @empty

                    <p class="text-sm text-gray-500">
                        No active products available.
                    </p>

                @endforelse

            </div>

            <p id="no-search-results"
               class="hidden py-5 text-center text-sm text-gray-500">
                No matching products found.
            </p>

        </div>
    </details>


    {{-- ==================================================
         SELECTED CHECKOUT PRODUCTS
    =================================================== --}}

    <div class="rounded-xl border bg-white p-5">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

            <h3 class="font-semibold text-gray-800">
                <i class="fas fa-clipboard-list mr-2 text-indigo-600"></i>
                Selected Checkout Products
            </h3>

            <span id="selected-count"
                  class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                0 products
            </span>

        </div>

        <div id="selected-products" class="space-y-4">
            <p class="py-5 text-center text-sm text-gray-500">
                Select products from cart, wishlist or catalogue.
            </p>
        </div>

        <div class="mt-5 space-y-4 border-t pt-4">

            <div class="flex items-center justify-between">
                <span class="font-medium text-gray-600">Estimated Subtotal</span>
                <span id="checkout-subtotal" class="text-xl font-bold text-gray-900">₹0.00</span>
            </div>

            <div class="max-w-sm">
                <label for="special-discount" class="mb-1 block text-sm font-semibold text-gray-700">
                    Special Discount Amount (₹)
                </label>
                <input type="number"
                       id="special-discount"
                       name="special_discount"
                       min="0"
                       step="0.01"
                       value="0"
                       placeholder="Enter discount amount"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <p id="discount-error" class="mt-1 hidden text-xs text-red-600">
                    Discount cannot be greater than the subtotal.
                </p>
            </div>

            <div class="flex items-center justify-between text-sm">
                <span class="font-medium text-gray-600">Special Discount</span>
                <span id="checkout-discount" class="font-semibold text-red-600">-₹0.00</span>
            </div>

            <div class="flex items-center justify-between border-t pt-3">
                <span class="font-semibold text-gray-800">Estimated Total</span>
                <span id="checkout-total" class="text-2xl font-bold text-indigo-700">₹0.00</span>
            </div>

            <p class="text-xs text-gray-400">
                This is a preview. The discount and final amount must also be validated and saved by the server when the checkout link is created.
            </p>

        </div>
    </div>


    {{-- ==================================================
         CUSTOMER ADDRESSES
    =================================================== --}}

    <div class="rounded-xl border bg-white p-5">

        <h3 class="mb-4 font-semibold text-gray-800">
            <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
            Customer Addresses
        </h3>

        @forelse($addresses as $address)

            <div class="mb-3 rounded-lg border p-4 last:mb-0">

                <label class="mb-3 flex cursor-pointer items-center gap-2">
                    <input type="radio"
                           name="address_id"
                           value="{{ $address->id }}"
                           class="rounded border-gray-300 text-indigo-600"
                           @checked($address->is_default || (!$addresses->contains('is_default', true) && $loop->first))>
                    <span class="text-sm font-semibold text-indigo-700">
                        Use this address
                    </span>
                </label>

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

        @empty

            <p class="text-sm text-gray-500">
                No saved addresses found.
            </p>

        @endforelse

    </div>

</div>

    <div class="mt-6 flex justify-end">
        <button type="submit"
                id="save-draft-btn"
                class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
            <i class="fas fa-save mr-2"></i>
            Save Draft
        </button>
    </div>

</form>

{{-- ======================================================
     JAVASCRIPT
====================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const getCheckboxes = () => document.querySelectorAll('.checkout-product');

    const selectedContainer = document.getElementById('selected-products');
    const subtotalElement = document.getElementById('checkout-subtotal');
    const discountInput = document.getElementById('special-discount');
    const discountElement = document.getElementById('checkout-discount');
    const totalElement = document.getElementById('checkout-total');
    const discountError = document.getElementById('discount-error');
    const countElement = document.getElementById('selected-count');
    const draftForm = document.getElementById('checkout-draft-form');
    const checkoutItemsInput = document.getElementById('checkout-items');

    const money = value => '₹' + Number(value).toFixed(2);

    // Get selected products
    function getSelectedItems() {
        return Array.from(getCheckboxes()).filter(input => input.checked);
    }

    // Calculate subtotal
    function calculateSubtotal() {

        return getSelectedItems().reduce((total, input) => {

            const price = Number(input.dataset.price) || 0;

            const quantity = Math.max(
                1,
                Number(
                    input.dataset.selectedQuantity ||
                    input.dataset.quantity || 1
                )
            );

            return total + price * quantity;

        }, 0);
    }

    // Update subtotal, special discount and estimated total.
    function updateTotals() {

        const subtotal = calculateSubtotal();
        let discount = Math.max(0, Number(discountInput?.value) || 0);
        const invalidDiscount = discount > subtotal;

        if (invalidDiscount) {
            discount = subtotal;
            if (discountError) discountError.classList.remove('hidden');
        } else if (discountError) {
            discountError.classList.add('hidden');
        }

        if (discountInput) {
            discountInput.max = subtotal.toFixed(2);
            if (Number(discountInput.value) > subtotal) {
                discountInput.value = subtotal.toFixed(2);
            }
        }

        subtotalElement.textContent = money(subtotal);
        if (discountElement) discountElement.textContent = '-' + money(discount);
        if (totalElement) totalElement.textContent = money(Math.max(0, subtotal - discount));

        countElement.textContent = getSelectedItems().length + ' products';
    }

    if (discountInput) {
        discountInput.addEventListener('input', updateTotals);
    }

    // Render selected products
    function renderSelection() {

        selectedContainer.innerHTML = '';

        const selected = getSelectedItems();

        if (selected.length === 0) {

            selectedContainer.innerHTML = `
                <p class="py-5 text-center text-sm text-gray-500">
                    Select products from cart, wishlist or catalogue.
                </p>
            `;

            updateTotals();
            return;
        }

        selected.forEach(input => {

            const row = document.createElement('div');

            row.className =
                'flex flex-wrap items-center gap-3 border-b pb-4 last:border-0';

            const image = document.createElement('img');

            image.src = input.dataset.image;
            image.alt = input.dataset.name;
            image.className =
                'h-16 w-16 rounded-lg border object-cover';

            const details = document.createElement('div');
            details.className = 'min-w-0 flex-1';

            const name = document.createElement('p');
            name.className = 'font-semibold text-gray-800';
            name.textContent = input.dataset.name;

            const variation = document.createElement('p');
            variation.className = 'text-xs text-indigo-600';
            variation.textContent =
                input.dataset.variantName || 'Simple Product';

            const sku = document.createElement('p');
            sku.className = 'text-xs text-gray-500';
            sku.textContent =
                'SKU: ' + (input.dataset.sku || 'N/A');

            details.append(name, variation, sku);

            const quantity = document.createElement('input');

            quantity.type = 'number';
            quantity.min = '1';
            quantity.max = '999';

            quantity.value =
                input.dataset.selectedQuantity ||
                input.dataset.quantity || 1;

            quantity.className =
                'w-20 rounded-lg border border-gray-300 px-2 py-2 text-sm';

            const linePrice = document.createElement('p');

            linePrice.className =
                'text-right font-semibold text-gray-800';

            function updateLinePrice() {

                const qty = Number(
                    input.dataset.selectedQuantity ||
                    input.dataset.quantity || 1
                );

                linePrice.textContent =
                    money(Number(input.dataset.price) * qty);
            }

            quantity.addEventListener('input', function () {

                let value = parseInt(this.value, 10);

                if (!Number.isFinite(value)) value = 1;

                value = Math.max(1, Math.min(999, value));

                this.value = value;

                input.dataset.selectedQuantity = value;

                updateLinePrice();
                updateTotals();

            });

            updateLinePrice();

            // Remove from checkout selection only
            const remove = document.createElement('button');

            remove.type = 'button';
            remove.className =
                'text-xs font-medium text-red-600 hover:text-red-800';

            remove.textContent = 'Remove';

            remove.addEventListener('click', function () {

                input.checked = false;

                delete input.dataset.selectedQuantity;

                const sourceCard = input.closest('.checkout-card') || input.closest('.product-card');
                const addProductButton = sourceCard?.querySelector('.add-simple-product-btn');
                if (addProductButton) {
                    addProductButton.innerHTML = '<i class="fas fa-plus mr-1"></i> Add Product';
                    addProductButton.classList.remove('bg-green-600', 'hover:bg-green-700');
                    addProductButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                }

                renderSelection();

            });

            const right = document.createElement('div');

            right.className =
                'flex flex-col items-end gap-2';

            right.append(linePrice, remove);

            row.append(image, details, quantity, right);

            selectedContainer.appendChild(row);

        });

        updateTotals();
    }


    // Attach selection behaviour to both existing and dynamically added items.
    function attachSelectionListener(input) {
        if (input.dataset.listenerAttached === '1') return;
        input.dataset.listenerAttached = '1';

        input.addEventListener('change', function () {
            if (this.checked) {
                this.dataset.selectedQuantity =
                    this.dataset.selectedQuantity || this.dataset.quantity || 1;
            } else {
                delete this.dataset.selectedQuantity;
            }
            renderSelection();
        });
    }

    getCheckboxes().forEach(attachSelectionListener);

    // Add simple products with a button (no visible checkbox).
    document.querySelectorAll('.add-simple-product-btn').forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.checkout-card') || this.closest('.product-card');
            if (!card) return;

            const input = card.querySelector('.checkout-product');
            if (!input || input.disabled || input.dataset.variantId) return;

            input.checked = true;
            input.dataset.selectedQuantity = input.dataset.selectedQuantity || input.dataset.quantity || '1';
            renderSelection();

            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check mr-1"></i> Added';
            this.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
            this.classList.add('bg-green-600', 'hover:bg-green-700');
        });
    });

    // Variation selection: choose a variation, then add it independently.
    document.querySelectorAll('.variation-select').forEach(select => {
        select.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            const card = this.closest('.checkout-card') || this.closest('.product-card');
            if (!card) return;

            const info = card.querySelector('.variation-info');
            const addButton = card.querySelector('.add-variation-btn');

            if (!option || !option.value) {
                if (addButton) addButton.disabled = true;
                if (info) info.textContent = 'Select a variation to view price and stock.';
                return;
            }

            const price = Number(option.dataset.price) || 0;
            const stock = Number(option.dataset.stock) || 0;
            const manageStock = option.dataset.manageStock === '1';
            const unavailable = option.disabled || (manageStock && stock <= 0);

            if (addButton) addButton.disabled = unavailable;

            if (info) {
                info.textContent = 'Price: ' + money(price) + ' | ' +
                    (manageStock ? 'Available stock: ' + stock : 'Stock not managed');
            }
        });
    });

    // Add the currently selected variation without replacing previously added variations.
    document.querySelectorAll('.add-variation-btn').forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.checkout-card') || this.closest('.product-card');
            if (!card) return;

            const select = card.querySelector('.variation-select');
            const option = select?.options[select.selectedIndex];
            const baseCheckbox = card.querySelector('.checkout-product');
            const itemsContainer = card.querySelector('.variation-items');

            if (!option || !option.value || !baseCheckbox || !itemsContainer || option.disabled) return;

            const manageStock = option.dataset.manageStock === '1';
            const stock = Number(option.dataset.stock) || 0;
            if (manageStock && stock <= 0) return;

            // Reuse an existing row for this exact variant to prevent duplicates.
            let variantCheckbox = Array.from(itemsContainer.querySelectorAll('.checkout-product'))
                .find(input => input.dataset.variantId === option.value);

            if (!variantCheckbox) {
                variantCheckbox = document.createElement('input');
                variantCheckbox.type = 'checkbox';
                variantCheckbox.className = 'checkout-product hidden';
                variantCheckbox.dataset.id = 'variant-' + baseCheckbox.dataset.productId + '-' + option.value;
                variantCheckbox.dataset.productId = baseCheckbox.dataset.productId;
                variantCheckbox.dataset.variantId = option.value;
                variantCheckbox.dataset.name = baseCheckbox.dataset.name;
                variantCheckbox.dataset.variantName = option.dataset.name || '';
                variantCheckbox.dataset.sku = option.dataset.sku || '';
                variantCheckbox.dataset.price = Number(option.dataset.price) || 0;
                variantCheckbox.dataset.image = baseCheckbox.dataset.image;
                variantCheckbox.dataset.source = button.dataset.source || baseCheckbox.dataset.source;
                variantCheckbox.dataset.quantity = '1';
                itemsContainer.appendChild(variantCheckbox);
                attachSelectionListener(variantCheckbox);
            } else {
                // Refresh price/name from the currently selected option.
                variantCheckbox.dataset.variantName = option.dataset.name || '';
                variantCheckbox.dataset.sku = option.dataset.sku || '';
                variantCheckbox.dataset.price = Number(option.dataset.price) || 0;
            }

            variantCheckbox.checked = true;
            variantCheckbox.dataset.selectedQuantity =
                variantCheckbox.dataset.selectedQuantity || '1';
            renderSelection();

            const info = card.querySelector('.variation-info');
            if (info) info.textContent = (option.dataset.name || 'Variation') + ' added to checkout.';
        });
    });

    // Horizontal category cards
    const categoryCards = document.querySelectorAll('.category-card');

    const productSearch = document.getElementById('product-search');

    const productCards = document.querySelectorAll('.product-card');

    const noResults = document.getElementById('no-search-results');

    let selectedCategory = 'all';

    function filterCatalogue() {

        const search = productSearch.value.toLowerCase().trim();

        let visibleCount = 0;

        productCards.forEach(card => {

            const categoryId = card.dataset.category || '';
            const productName = card.dataset.search || '';

            const categoryMatch =
                selectedCategory === 'all' ||
                categoryId === selectedCategory;

            const searchMatch =
                productName.includes(search);

            const visible = categoryMatch && searchMatch;

            card.classList.toggle('hidden', !visible);

            if (visible) visibleCount++;

        });

        if (noResults) {
            noResults.classList.toggle('hidden', visibleCount > 0);
        }
    }

    // Category click
    categoryCards.forEach(card => {

        card.addEventListener('click', function () {

            selectedCategory = this.dataset.category;

            categoryCards.forEach(item => {

                item.classList.remove(
                    'border-indigo-600',
                    'bg-indigo-50'
                );

                item.classList.add(
                    'border-gray-200',
                    'bg-white'
                );

            });

            this.classList.remove(
                'border-gray-200',
                'bg-white'
            );

            this.classList.add(
                'border-indigo-600',
                'bg-indigo-50'
            );

            filterCatalogue();

        });

    });

    // Product name and SKU search
    if (productSearch) {
        productSearch.addEventListener('input', filterCatalogue);
    }

    // Prepare selected products and submit the draft.
    draftForm.addEventListener('submit', function (event) {

        const selected = getSelectedItems();

        if (selected.length === 0) {
            event.preventDefault();
            alert('Please select at least one product.');
            return;
        }

        const address = document.querySelector(
            'input[name="address_id"]:checked'
        );

        if (!address) {
            event.preventDefault();
            alert('Please select a customer address.');
            return;
        }

        const subtotal = calculateSubtotal();
        const discount = Math.max(0, Number(discountInput?.value) || 0);

        if (discount > subtotal) {
            event.preventDefault();
            alert('Discount cannot be greater than subtotal.');
            return;
        }

        const items = selected.map(input => ({
            product_id: Number(input.dataset.productId),
            product_variant_id: input.dataset.variantId
                ? Number(input.dataset.variantId)
                : null,
            quantity: Math.max(
                1,
                Math.min(
                    999,
                    Number(
                        input.dataset.selectedQuantity ||
                        input.dataset.quantity ||
                        1
                    )
                )
            ),
            source: input.dataset.source || 'manual'
        }));

        checkoutItemsInput.value = JSON.stringify(items);
    });

    // Initial state
    renderSelection();

});
</script>

@endsection
