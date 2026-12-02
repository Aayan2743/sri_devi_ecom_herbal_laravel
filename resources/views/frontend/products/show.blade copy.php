
@extends('layouts.frontend')

@section('title', 'Herbal Bath Powder | Sri Devi Herbals')

@section('content')

@php
    $product = [
        'name' => 'Natural Herbal Bath Powder',
        'category' => 'Bath & Body Care',
        'price' => 299,
        'old_price' => 399,
        'rating' => 4.8,
        'reviews' => 124,
        'description' => 'Inspired by traditional Indian bathing rituals, this herbal bath powder brings together botanical ingredients for your daily personal-care routine.',
        'images' => [
            'https://placehold.co/700x750/e8eee2/24583b?text=Herbal+Bath+Powder',
            'https://placehold.co/700x750/f1eadb/24583b?text=Product+View+2',
            'https://placehold.co/700x750/e8eee2/24583b?text=Ingredients',
            'https://placehold.co/700x750/f1eadb/24583b?text=Packaging',
        ],
        'sizes' => [
            ['name' => '100g', 'price' => 149],
            ['name' => '200g', 'price' => 299],
            ['name' => '500g', 'price' => 649],
        ],
        'ingredients' => ['Neem', 'Turmeric', 'Rose', 'Vetiver', 'Amla'],
    ];
@endphp

<!-- BREADCRUMB -->
<section class="bg-[#F7F8F1] py-4">
    <div class="max-w-7xl mx-auto px-5 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ url('/category/body-care') }}" class="hover:text-green-700">Bath & Body</a>
        <span class="mx-2">/</span>
        <span class="text-[#24583B]">{{ $product['name'] }}</span>
    </div>
</section>

<!-- PRODUCT DETAILS -->
<section class="py-12 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-12">

        <!-- IMAGE GALLERY -->
        <div>
            <div class="relative bg-[#F3F5E9] rounded-3xl overflow-hidden">
                <span class="absolute top-5 left-5 z-10 bg-[#24583B] text-white text-xs px-4 py-2 rounded-full">
                    BEST SELLER
                </span>

                <img
                    id="mainProductImage"
                    src="{{ $product['images'][0] }}"
                    alt="{{ $product['name'] }}"
                    class="w-full h-[420px] md:h-[580px] object-cover transition duration-300">
            </div>

            <div class="grid grid-cols-4 gap-3 mt-4">
                @foreach($product['images'] as $image)
                    <button type="button"
                        onclick="changeProductImage(this)"
                        class="product-thumbnail border-2 border-transparent rounded-xl overflow-hidden hover:border-[#24583B]">
                        <img src="{{ $image }}"
                            alt="Product image"
                            class="w-full h-24 object-cover">
                    </button>
                @endforeach
            </div>
        </div>

        <!-- PRODUCT INFORMATION -->
        <div class="flex flex-col">

            <span class="text-xs uppercase tracking-[3px] text-[#9A773D]">
                {{ $product['category'] }}
            </span>

            <h1 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-4 leading-tight">
                {{ $product['name'] }}
            </h1>

            <!-- RATING -->
            <div class="flex items-center gap-3 mt-5">
                <span class="text-yellow-500 text-lg">★★★★★</span>
                <span class="text-sm text-gray-500">
                    {{ $product['rating'] }} | {{ $product['reviews'] }} Reviews
                </span>
            </div>

            <!-- PRICE -->
            <div class="flex items-center gap-4 mt-7">
                <span id="productPrice" class="text-3xl font-bold text-[#24583B]">
                    ₹{{ $product['sizes'][1]['price'] }}
                </span>

                <span class="text-lg text-gray-400 line-through">
                    ₹399
                </span>

                <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-sm font-semibold">
                    25% OFF
                </span>
            </div>

            <p class="text-gray-600 leading-8 mt-6">
                {{ $product['description'] }}
            </p>

            <!-- SIZE -->
            <div class="mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-[#234A32]">Select Weight</h3>
                    <span id="selectedSizeLabel" class="text-sm text-[#24583B]">200g</span>
                </div>

                <div class="flex flex-wrap gap-3">
                    @foreach($product['sizes'] as $index => $size)
                        <button type="button"
                            data-price="{{ $size['price'] }}"
                            data-size="{{ $size['name'] }}"
                            onclick="selectSize(this)"
                            class="size-option border border-gray-300 px-6 py-3 rounded-xl hover:border-[#24583B] {{ $index === 1 ? 'bg-[#24583B] text-white border-[#24583B]' : '' }}">
                            {{ $size['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- QUANTITY -->
            <div class="mt-8">
                <h3 class="font-semibold text-[#234A32] mb-4">Quantity</h3>

                <div class="flex items-center border border-gray-200 rounded-xl w-fit">
                    <button type="button" onclick="changeQty(-1)"
                        class="px-5 py-3 text-xl hover:bg-gray-100">−</button>

                    <span id="quantity" class="px-5 font-semibold">1</span>

                    <button type="button" onclick="changeQty(1)"
                        class="px-5 py-3 text-xl hover:bg-gray-100">+</button>
                </div>
            </div>

            <!-- CART BUTTONS -->

            <div class="grid sm:grid-cols-2 gap-4 mt-9">

                <button type="button"
                    id="addToCartBtn"
                    class="bg-[#24583B] text-white py-4 rounded-full font-semibold hover:bg-[#183F29] transition">
                    🛒 Add to Cart
                </button>

                <button type="button"
                    id="buyNowBtn"
                    class="border border-[#24583B] text-[#24583B] py-4 rounded-full font-semibold hover:bg-[#F3F5E9] transition">
                    Buy Now →
                </button>

            </div>

            <p id="cartMessage" class="text-sm mt-4"></p>


            <!-- SERVICE INFO -->
            <div class="grid grid-cols-2 gap-4 mt-9 border-t border-gray-100 pt-7">
                <div class="text-sm text-gray-500">🌿 Botanical inspiration</div>
                <div class="text-sm text-gray-500">📦 Secure packaging</div>
                <div class="text-sm text-gray-500">🚚 Delivery information</div>
                <div class="text-sm text-gray-500">💬 Customer support</div>
            </div>

        </div>
    </div>
</section>

<!-- PRODUCT HIGHLIGHTS -->
<section class="bg-[#F7F8F1] py-16">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-12">
            <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
                Nature Inspired
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#234A32] mt-4">
                Explore the Ingredients
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">
            @foreach($product['ingredients'] as $ingredient)
                <div class="bg-white rounded-2xl p-7 text-center shadow-sm hover:shadow-lg transition">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#EEF3E7] flex items-center justify-center text-3xl">
                        🌿
                    </div>
                    <h3 class="font-semibold text-[#24583B] mt-4">
                        {{ $ingredient }}
                    </h3>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PRODUCT DESCRIPTION -->
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">

        <div class="text-center mb-12">
            <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
                Know Your Product
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#234A32] mt-4">
                Product Details
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-10">

            <div>
                <h3 class="text-xl font-semibold text-[#24583B]">
                    Description
                </h3>
                <p class="text-gray-600 leading-8 mt-4">
                    {{ $product['description'] }}
                </p>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-[#24583B]">
                    How to Use
                </h3>
                <p class="text-gray-600 leading-8 mt-4">
                    Prepare and use the product according to the instructions
                    printed on the actual product packaging.
                </p>
            </div>

        </div>

        <!-- PRODUCT SPECIFICATIONS -->
        <div class="mt-14 border border-gray-100 rounded-2xl overflow-hidden">
            <h3 class="font-semibold text-[#24583B] p-5 bg-[#F7F8F1]">
                Product Specifications
            </h3>

            <div class="divide-y divide-gray-100">
                <div class="flex justify-between p-5 text-sm">
                    <span class="text-gray-500">Product Name</span>
                    <span class="font-medium">{{ $product['name'] }}</span>
                </div>

                <div class="flex justify-between p-5 text-sm">
                    <span class="text-gray-500">Category</span>
                    <span class="font-medium">{{ $product['category'] }}</span>
                </div>

                <div class="flex justify-between p-5 text-sm">
                    <span class="text-gray-500">Available Sizes</span>
                    <span class="font-medium">100g, 200g, 500g</span>
                </div>

                <div class="flex justify-between p-5 text-sm">
                    <span class="text-gray-500">Brand</span>
                    <span class="font-medium">Sri Devi Herbals</span>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- RELATED PRODUCTS -->
<section class="bg-[#F7F8F1] py-20">
    <div class="max-w-7xl mx-auto px-5">

        <div class="text-center mb-12">
            <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
                Discover More
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#234A32] mt-4">
                You May Also Like
            </h2>
        </div>

        @php
            $relatedProducts = [
                ['name' => 'Herbal Hair Oil', 'price' => 249],
                ['name' => 'Neem Face Wash', 'price' => 199],
                ['name' => 'Herbal Soap', 'price' => 99],
                ['name' => 'Rose Face Pack', 'price' => 179],
            ];
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $item)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition">
                    <img src="https://placehold.co/400x400/e8eee2/24583b?text=Herbal+Product"
                        alt="{{ $item['name'] }}"
                        class="w-full aspect-square object-cover">

                    <div class="p-5">
                        <h3 class="font-semibold text-[#24583B]">
                            {{ $item['name'] }}
                        </h3>

                        <p class="text-lg font-bold text-[#24583B] mt-2">
                            ₹{{ $item['price'] }}
                        </p>

                        <a href="{{ route('demo.product') }}"
                            class="block text-center mt-4 border border-[#24583B] text-[#24583B] py-2 rounded-full hover:bg-[#24583B] hover:text-white transition text-sm">
                            View Product
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- DEMO JAVASCRIPT -->
<script>
    function changeProductImage(button) {
        const image = button.querySelector('img').src;

        document.getElementById('mainProductImage').src = image;

        document.querySelectorAll('.product-thumbnail').forEach(item => {
            item.classList.remove('border-[#24583B]');
        });

        button.classList.add('border-[#24583B]');
    }

    function selectSize(button) {
        document.querySelectorAll('.size-option').forEach(item => {
            item.classList.remove('bg-[#24583B]', 'text-white', 'border-[#24583B]');
        });

        button.classList.add('bg-[#24583B]', 'text-white', 'border-[#24583B]');

        document.getElementById('productPrice').textContent =
            '₹' + button.dataset.price;

        document.getElementById('selectedSizeLabel').textContent =
            button.dataset.size;
    }

    function changeQty(value) {
        const quantity = document.getElementById('quantity');
        let current = parseInt(quantity.textContent);

        quantity.textContent = Math.max(1, current + value);
    }

    function demoCart(action) {
        const quantity = document.getElementById('quantity').textContent;
        const size = document.getElementById('selectedSizeLabel').textContent;
        const price = document.getElementById('productPrice').textContent;

        alert(
            'Demo only\n' +
            'Product: Natural Herbal Bath Powder\n' +
            'Size: ' + size + '\n' +
            'Quantity: ' + quantity + '\n' +
            'Price: ' + price + '\n' +
            'Action: ' + action
        );
    }


document.addEventListener('DOMContentLoaded', function () {

    const addButton = document.getElementById('addToCartBtn');
    const buyButton = document.getElementById('buyNowBtn');
    const message = document.getElementById('cartMessage');

    async function addProductToCart() {

        const size = document.getElementById('selectedSizeLabel').textContent;
        const quantity = document.getElementById('quantity').textContent;

        addButton.disabled = true;
        addButton.textContent = 'Adding...';

        try {
            const response = await fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    size: size,
                    quantity: quantity
                })
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to add product.');
            }

            message.textContent = result.message;
            message.className = 'text-sm mt-4 text-green-700';

            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                cartCount.textContent = result.cart_count;
            }

        } catch (error) {
            message.textContent = error.message;
            message.className = 'text-sm mt-4 text-red-600';

        } finally {
            addButton.disabled = false;
            addButton.innerHTML = '🛒 Add to Cart';
        }
    }

    addButton?.addEventListener('click', addProductToCart);

    buyButton?.addEventListener('click', async function () {
        await addProductToCart();

        if (message.classList.contains('text-green-700')) {
            window.location.href = "{{ route('cart.index') }}";
        }
    });

});


</script>

@endsection
