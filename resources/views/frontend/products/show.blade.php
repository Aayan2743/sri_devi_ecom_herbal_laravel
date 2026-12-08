
@extends('layouts.frontend')

@section('title', $product->seo_title ?: $product->name . ' | Sri Devi Herbals')

@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')

<section class="max-w-7xl mx-auto px-5 py-10">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
        <span class="mx-2">/</span>

        @if($product->category)
            <a href="{{ url('/category/' . $product->category->slug) }}"
               class="hover:text-green-700">
                {{ $product->category->name }}
            </a>
            <span class="mx-2">/</span>
        @endif

        <span class="text-[#24583B]">{{ $product->name }}</span>
    </div>

    <!-- Product Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16">

        <!-- Product Gallery -->
        <div>

            @php
                $primaryImage = $product->images->firstWhere('is_primary', true)
                    ?? $product->images->first();
            @endphp

            <div class="bg-[#F3F6ED] rounded-2xl overflow-hidden aspect-square">
                @if($primaryImage)
                    <img
                        id="mainProductImage"
                        src="{{ asset('storage/' . $primaryImage->image_path) }}"
                        alt="{{ $primaryImage->alt_text ?: $product->name }}"
                        class="w-full h-full object-contain"
                    >
                @else
                    <div class="w-full h-full flex items-center justify-center text-7xl">
                        🌿
                    </div>
                @endif
            </div>

            <!-- Thumbnails -->
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-3 mt-4">

                    @foreach($product->images as $image)
                        <button
                            type="button"
                            onclick="changeProductImage(this)"
                            data-image="{{ asset('storage/' . $image->image_path) }}"
                            class="border-2 border-gray-200 rounded-xl overflow-hidden aspect-square hover:border-[#24583B] focus:border-[#24583B]">

                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $image->alt_text ?: $product->name }}"
                                class="w-full h-full object-cover"
                                loading="lazy"
                            >
                        </button>
                    @endforeach

                </div>
            @endif

        </div>

        <!-- Product Information -->
        <div>

            @if($product->category)
                <p class="text-sm uppercase tracking-widest text-[#A17B3F] font-semibold">
                    {{ $product->category->name }}
                </p>
            @endif

            <h1 class="text-3xl md:text-4xl font-bold text-[#23452F] mt-3">
                {{ $product->name }}
            </h1>

            <p class="text-sm text-gray-500 mt-3">
                SKU: {{ $product->sku ?: 'N/A' }}
            </p>

            @if($product->brand)
                <p class="text-sm text-gray-600 mt-2">
                    Brand: {{ $product->brand->name }}
                </p>
            @endif

            @if($product->short_description)
                {{-- <p class="text-gray-600 leading-7 mt-5">
                    {{ !! $product->short_description !! }}
                </p> --}}

                <div class="product-description max-w-none text-gray-700 leading-8">
    {!! $product->short_description !!}
</div>
            @endif

            <!-- Product Pricing -->
            <div class="mt-6">

                @if($product->product_type === 'variable')

                    @php
                        $firstVariant = $product->variants->first();
                    @endphp

                    @if($firstVariant)

                        <div class="flex items-center gap-3">
                            <span id="productSalePrice"
                                  class="text-3xl font-bold text-[#24583B]">
                                ₹{{ number_format(
                                    $firstVariant->sale_price > 0 &&
                                    $firstVariant->sale_price < $firstVariant->price
                                        ? $firstVariant->sale_price
                                        : $firstVariant->price,
                                    2
                                ) }}
                            </span>

                            <span id="productRegularPrice"
                                  class="text-lg text-gray-400 line-through
                                  {{ $firstVariant->sale_price > 0 && $firstVariant->sale_price < $firstVariant->price ? '' : 'hidden' }}">
                                ₹{{ number_format($firstVariant->price, 2) }}
                            </span>
                        </div>

                    @else
                        <p class="text-gray-500">Price unavailable</p>
                    @endif

                @else

                    @php
                        $regularPrice = (float) $product->price;
                        $salePrice = (float) $product->sale_price;

                        $finalPrice = $salePrice > 0 && $salePrice < $regularPrice
                            ? $salePrice
                            : $regularPrice;
                    @endphp

                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-bold text-[#24583B]">
                            ₹{{ number_format($finalPrice, 2) }}
                        </span>

                        @if($finalPrice < $regularPrice)
                            <span class="text-lg text-gray-400 line-through">
                                ₹{{ number_format($regularPrice, 2) }}
                            </span>
                        @endif
                    </div>

                @endif

            </div>

            <!-- Variable Product Selection -->
           {{-- Simple Product Stock --}}
@if($product->product_type === 'simple')
    <div class="mt-4" id="simpleStock">

        @if(!$product->manage_stock)
            <p class="text-sm font-semibold text-green-700">
                ✓ Available
            </p>

        @elseif($product->stock_quantity > 0)
            <p class="text-sm font-semibold text-green-700">
                ✓ {{ $product->stock_quantity }} units available
            </p>

        @else
            <p class="text-sm font-semibold text-red-600">
                Out of Stock
            </p>
        @endif

    </div>
@endif

{{-- Variable Product Selection --}}
@if($product->product_type === 'variable')
    <div class="mt-6">
        <label for="productVariant"
               class="block text-sm font-semibold text-gray-700 mb-2">
            Select Variation
        </label>

        <select id="productVariant"
                class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-700">

            @forelse($product->variants->where('is_active', true) as $variant)
                <option
                    value="{{ $variant->id }}"
                    data-price="{{ $variant->price }}"
                    data-sale-price="{{ $variant->sale_price ?? '' }}"
                    data-stock-managed="{{ $variant->manage_stock ? '1' : '0' }}"
                    data-stock="{{ $variant->stock_quantity }}">

                    {{ $variant->name }}
                </option>
            @empty
                <option value="">No variations available</option>
            @endforelse
        </select>

        <p id="variantStock" class="text-sm text-gray-500 mt-3"></p>
    </div>
@endif

            <!-- Quantity -->
            <div class="mt-7">

                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Quantity
                </label>

                <div class="flex items-center border border-gray-300 rounded-xl w-fit">

                    <button type="button"
                            onclick="changeQuantity(-1)"
                            class="px-5 py-3 text-xl hover:bg-gray-100">
                        −
                    </button>

                    <input
                        type="number"
                        id="productQuantity"
                        value="1"
                        min="1"
                        class="w-16 text-center border-x border-gray-300 py-3 outline-none"
                    >

                    <button type="button"
                            onclick="changeQuantity(1)"
                            class="px-5 py-3 text-xl hover:bg-gray-100">
                        +
                    </button>

                </div>

            </div>

            <!-- Add To Cart -->
           <div class="mt-8">
    <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST">
        @csrf

        <input type="hidden" name="product_id" value="{{ $product->id }}">

   

        <input type="hidden"
       name="variant_id"
       id="selectedVariantId"
       value="{{ $product->variants->first()?->id }}">

        <input type="hidden" name="quantity" id="cartQuantity" value="1">

        <button
            type="submit"
            class="w-full bg-[#24583B] text-white font-semibold py-4 rounded-xl hover:bg-[#23452F] transition">
            Add To Cart
        </button>
    </form>

      @if(Auth::guard('customer')->check())

    @php
        $customer = Auth::guard('customer')->user();

        $isWishlisted = $customer->wishlist()
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();
    @endphp

    <form id="addToWishlistForm"
          action="{{ $isWishlisted
              ? route('customer.wishlist.destroy', $product->id)
              : route('customer.wishlist.store', $product->id) }}"
          method="POST"
          data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
          data-store-url="{{ route('customer.wishlist.store', $product->id) }}"
          data-destroy-url="{{ route('customer.wishlist.destroy', $product->id) }}"
          class="mt-3">

        @csrf

        @if($isWishlisted)
            @method('DELETE')
        @endif

        <button type="submit"
                id="wishlistButton"
                class="w-full font-semibold py-4 rounded-xl transition
                {{ $isWishlisted
                    ? 'bg-red-600 text-white border border-red-600 hover:bg-red-700'
                    : 'border border-[#24583B] text-[#24583B] hover:bg-[#F3F6ED]' }}">

            {{ $isWishlisted ? '♥ Remove From Wishlist' : '♡ Add To Wishlist' }}

        </button>
    </form>

    <div id="wishlistMessage"
         class="hidden mt-3 p-3 rounded-lg text-sm">
    </div>

@endif

    <div id="cartMessage" class="hidden mt-3 p-3 rounded-lg text-sm"></div>

    @if($errors->has('quantity'))
    <div class="mt-3 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        {{ $errors->first('quantity') }}
    </div>
@endif

@if($errors->has('variant_id'))
    <div class="mt-3 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        {{ $errors->first('variant_id') }}
    </div>
@endif
            </div>

            <!-- Benefits -->
            <div class="grid grid-cols-3 gap-3 mt-8 text-center">

                <div class="bg-[#F3F6ED] rounded-xl p-4">
                    <div class="text-2xl">🌿</div>
                    <p class="text-xs font-semibold mt-2">Natural Care</p>
                </div>

                <div class="bg-[#F3F6ED] rounded-xl p-4">
                    <div class="text-2xl">📦</div>
                    <p class="text-xs font-semibold mt-2">Quality Products</p>
                </div>

                <div class="bg-[#F3F6ED] rounded-xl p-4">
                    <div class="text-2xl">🚚</div>
                    <p class="text-xs font-semibold mt-2">Fast Delivery</p>
                </div>

            </div>

        </div>

    </div>

    <!-- Product Description -->
    @if($product->description)
        <div class="mt-16 border-t pt-10">

            <h2 class="text-2xl font-bold text-[#23452F] mb-5">
                Product Description
            </h2>

           <div class="product-description max-w-none text-gray-700 leading-8">
    {!! $product->description !!}
</div>

        </div>
    @endif

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())

        <div class="mt-16">

            <h2 class="text-2xl font-bold text-[#23452F] mb-7">
                Related Products
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">

                @foreach($relatedProducts as $related)

                    <a href="{{ url('/product/' . $related->slug) }}"
                       class="border rounded-2xl overflow-hidden hover:shadow-lg transition">

                        <div class="aspect-square bg-[#F3F6ED]">

                            @if($related->images->isNotEmpty())
                                <img
                                    src="{{ asset('storage/' . $related->images->first()->image_path) }}"
                                    alt="{{ $related->name }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl">
                                    🌿
                                </div>
                            @endif

                        </div>

                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800">
                                {{ $related->name }}
                            </h3>

                            <p class="text-sm text-[#24583B] font-bold mt-2">
                                @if($related->product_type === 'variable')
                                    @php
                                        $relatedVariant = $related->variants()
                                            ->where('is_active', true)
                                            ->orderBy('price')
                                            ->first();
                                    @endphp

                                    @if($relatedVariant)
                                        ₹{{ number_format($relatedVariant->price, 2) }}
                                    @else
                                        Price unavailable
                                    @endif
                                @else
                                    ₹{{ number_format($related->price, 2) }}
                                @endif
                            </p>
                        </div>

                    </a>

                @endforeach

            </div>

        </div>

    @endif

</section>

@endsection

@push('scripts')

<script>
    function changeProductImage(button) {
        const mainImage = document.getElementById('mainProductImage');

        if (mainImage) {
            mainImage.src = button.dataset.image;
        }
    }

  function changeQuantity(change) {
    const quantity = document.getElementById('productQuantity');
    const cartQuantity = document.getElementById('cartQuantity');

    let value = parseInt(quantity.value) || 1;

    value += change;

    if (value < 1) {
        value = 1;
    }

    quantity.value = value;

    if (cartQuantity) {
        cartQuantity.value = value;
    }
}

    const variantSelect = document.getElementById('productVariant');

    const selectedVariantId = document.getElementById('selectedVariantId');
const productQuantity = document.getElementById('productQuantity');
const cartQuantity = document.getElementById('cartQuantity');
const addToCartForm = document.getElementById('addToCartForm');

if (addToCartForm) {
    addToCartForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const button = this.querySelector('button[type="submit"]');
        const messageBox = document.getElementById('cartMessage');

        const originalText = button.textContent;

        button.disabled = true;
        button.textContent = 'Adding...';

        messageBox.classList.add('hidden');

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(this)
            });

            const data = await response.json();

            messageBox.classList.remove('hidden');

            if (!response.ok || !data.success) {
                messageBox.className =
                    'mt-3 p-3 rounded-lg text-sm bg-red-50 text-red-700 border border-red-200';

                messageBox.textContent =
                    data.message || 'Unable to add product to cart.';
            } else {
                messageBox.className =
                    'mt-3 p-3 rounded-lg text-sm bg-green-50 text-green-700 border border-green-200';

                messageBox.textContent = data.message;

                // Update cart count wherever data-cart-count is used
               document.querySelectorAll('[data-cart-count]').forEach(element => {
    element.textContent = data.cart_count;

    if (data.cart_count > 0) {
        element.classList.remove('hidden');
        element.classList.add('flex');
    } else {
        element.classList.remove('flex');
        element.classList.add('hidden');
    }
});
            }

        } catch (error) {
            messageBox.classList.remove('hidden');
            messageBox.className =
                'mt-3 p-3 rounded-lg text-sm bg-red-50 text-red-700';

            messageBox.textContent = 'Something went wrong. Please try again.';
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });
}

    if (variantSelect) {
        variantSelect.addEventListener('change', function () {
            selectedVariantId.value = this.value;

            const selected = this.options[this.selectedIndex];

            const regularPrice = parseFloat(selected.dataset.price) || 0;
            const salePrice = parseFloat(selected.dataset.salePrice) || 0;

            const finalPrice =
                salePrice > 0 && salePrice < regularPrice
                    ? salePrice
                    : regularPrice;

            document.getElementById('productSalePrice').textContent =
                '₹' + finalPrice.toFixed(2);

            const regularElement = document.getElementById('productRegularPrice');

            if (salePrice > 0 && salePrice < regularPrice) {
                regularElement.textContent = '₹' + regularPrice.toFixed(2);
                regularElement.classList.remove('hidden');
            } else {
                regularElement.classList.add('hidden');
            }

            const stockElement = document.getElementById('variantStock');
if (selected.dataset.stockManaged === '1') {

    const stock = parseInt(selected.dataset.stock) || 0;

    if (stock > 0) {
        stockElement.textContent = '✓ ' + stock + ' units available';
        stockElement.className = 'text-sm text-green-700 font-semibold mt-3';
    } else {
        stockElement.textContent = 'Out of Stock';
        stockElement.className = 'text-sm text-red-600 font-semibold mt-3';
    }

} else {

    stockElement.textContent = '✓ Available';
    stockElement.className = 'text-sm text-green-700 font-semibold mt-3';

}
        });

        variantSelect.dispatchEvent(new Event('change'));
    }

    if (productQuantity && cartQuantity) {
    productQuantity.addEventListener('input', function () {
        cartQuantity.value = Math.max(1, parseInt(this.value) || 1);
    });
}


// AJAX Add to Wishlist
// AJAX Wishlist Toggle
const wishlistForm = document.getElementById('addToWishlistForm');

if (wishlistForm) {

    wishlistForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const form = this;
        const button = document.getElementById('wishlistButton');
        const messageBox = document.getElementById('wishlistMessage');

        const isWishlisted = form.dataset.wishlisted === '1';

        button.disabled = true;
        button.textContent = isWishlisted ? 'Removing...' : 'Adding...';

        try {

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Wishlist update failed.');
            }

            // Toggle wishlist state
            const newWishlistedState = !isWishlisted;

            form.dataset.wishlisted = newWishlistedState ? '1' : '0';

            if (newWishlistedState) {

                form.action = form.dataset.destroyUrl;

                let methodInput = form.querySelector('input[name="_method"]');

                if (!methodInput) {
                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    form.appendChild(methodInput);
                }

                methodInput.value = 'DELETE';

                button.textContent = '♥ Remove From Wishlist';

                button.className =
                    'w-full font-semibold py-4 rounded-xl transition bg-red-600 text-white border border-red-600 hover:bg-red-700';

            } else {

                form.action = form.dataset.storeUrl;

                const methodInput = form.querySelector('input[name="_method"]');

                if (methodInput) {
                    methodInput.remove();
                }

                button.textContent = '♡ Add To Wishlist';

                button.className =
                    'w-full font-semibold py-4 rounded-xl transition border border-[#24583B] text-[#24583B] hover:bg-[#F3F6ED]';

            }

            // Update header wishlist count
            document.querySelectorAll('[data-wishlist-count]').forEach(element => {

                element.textContent = data.wishlist_count;

                element.classList.toggle(
                    'hidden',
                    data.wishlist_count <= 0
                );

                if (data.wishlist_count > 0) {
                    element.classList.add('flex');
                } else {
                    element.classList.remove('flex');
                }

            });

            messageBox.className =
                'mt-3 p-3 rounded-lg text-sm bg-green-50 text-green-700';

            messageBox.textContent = data.message;

        } catch (error) {

            messageBox.className =
                'mt-3 p-3 rounded-lg text-sm bg-red-50 text-red-700';

            messageBox.textContent = error.message;

        } finally {

            messageBox.classList.remove('hidden');

            button.disabled = false;

        }

    });

}

console.log('Wishlist AJAX script loaded');
</script>

@endpush


@push('styles')
<style>
    .product-description p {
        margin-bottom: 14px;
    }

    .product-description strong {
        font-weight: 700;
        color: #23452F;
    }

    .product-description ol,
    .product-description ul {
        margin: 12px 0 18px 24px;
        padding-left: 12px;
    }

    .product-description ol {
        list-style-type: decimal;
    }

    .product-description ul {
        list-style-type: disc;
    }

    .product-description li {
        padding-left: 5px;
        margin-bottom: 8px;
    }

    .product-description h2,
    .product-description h3 {
        color: #23452F;
        font-weight: 700;
        margin: 20px 0 10px;
    }
</style>
@endpush
