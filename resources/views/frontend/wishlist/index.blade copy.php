
@extends('layouts.customer')

@section('title', 'My Wishlist | Sri Devi Herbals')

@section('content')

<section class="max-w-7xl mx-auto px-5 py-10">

    {{-- Heading --}}
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-[#23452F]">
            My Wishlist
        </h1>
        <p class="text-sm text-gray-500 mt-2">
            Your favourite herbal products in one place.
        </p>
    </div>

    @if($wishlistItems->isNotEmpty())

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">

            @foreach($wishlistItems as $item)

                @php
                    $product = $item->product;

                    $variant = $product && $product->product_type === 'variable'
                        ? $product->variants->first()
                        : null;

                    $price = $variant ? $variant->price : $product?->price;
                    $salePrice = $variant ? $variant->sale_price : $product?->sale_price;

                    $hasDiscount = $price !== null
                        && $salePrice !== null
                        && (float) $salePrice > 0
                        && (float) $salePrice < (float) $price;

                    $finalPrice = $hasDiscount ? $salePrice : $price;

                    $image = $product?->images->first();
                @endphp

                @if($product)
                    <div class="group bg-white border border-gray-100
                                rounded-2xl overflow-hidden shadow-sm
                                hover:shadow-lg transition">

                        {{-- Product Image --}}
                        <div class="relative aspect-square bg-[#F3F6ED]">

                            <a href="{{ url('/product/' . $product->slug) }}"
                               class="block w-full h-full">

                                @if($image)
                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover
                                               group-hover:scale-105 transition duration-300"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="text-5xl">🌿</span>
                                    </div>
                                @endif

                            </a>

                            {{-- Remove Wishlist --}}
                            <form method="POST"
                                  action="{{ route('customer.wishlist.destroy', $product->id) }}"
                                  class="absolute top-3 right-3">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-10 h-10 rounded-full bg-white
                                               border border-gray-200 shadow-md
                                               flex items-center justify-center
                                               hover:bg-red-50 transition"
                                        title="Remove from wishlist">

                                    <svg class="w-5 h-5 text-red-600"
                                         viewBox="0 0 24 24"
                                         fill="currentColor"
                                         stroke="currentColor"
                                         stroke-width="1.5">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>
                                    </svg>

                                </button>
                            </form>

                        </div>

                        {{-- Product Details --}}
                        <div class="p-3 sm:p-4">

                            <a href="{{ url('/product/' . $product->slug) }}">
                                <h3 class="text-sm font-semibold text-gray-800
                                           line-clamp-2 min-h-10 hover:text-[#24583B]">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            <div class="flex items-center gap-2 flex-wrap mt-3">

                                @if($finalPrice !== null)
                                    <span class="font-bold text-[#24583B]">
                                        ₹{{ number_format((float) $finalPrice, 2) }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-500">
                                        Price unavailable
                                    </span>
                                @endif

                                @if($hasDiscount)
                                    <span class="text-xs text-gray-400 line-through">
                                        ₹{{ number_format((float) $price, 2) }}
                                    </span>
                                @endif

                            </div>

                            <a href="{{ url('/product/' . $product->slug) }}"
                               class="block text-center w-full mt-4
                                      bg-[#24583B] text-white text-sm
                                      font-semibold py-2.5 rounded-xl
                                      hover:bg-[#173D2B] transition">
                                View Product
                            </a>

                        </div>

                    </div>
                @endif

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $wishlistItems->links() }}
        </div>

    @else

        {{-- Empty Wishlist --}}
        <div class="bg-white border border-gray-200 rounded-2xl
                    text-center py-16 px-5">

            <div class="text-6xl mb-4">♡</div>

            <h2 class="text-xl font-semibold text-gray-800">
                Your wishlist is empty
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Explore our products and save your favourites here.
            </p>

            <a href="{{ route('home') }}"
               class="inline-block mt-6 px-6 py-3 bg-[#24583B]
                      text-white text-sm font-semibold rounded-xl
                      hover:bg-[#173D2B] transition">
                Continue Shopping
            </a>

        </div>

    @endif

</section>

@endsection
