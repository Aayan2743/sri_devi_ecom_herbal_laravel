
@extends('layouts.customer')

@section('title', 'My Wishlist | Sri Devi Herbals')

@section('customer-content')

<div class="space-y-6">

    {{-- Page Heading --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#23452F]">
                My Wishlist
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Your favourite herbal products in one place.
            </p>
        </div>

        <span class="text-sm font-medium text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
           <span data-wishlist-total>
    {{ $wishlistItems->total() }}
</span>
Saved Products
        </span>
    </div>

    {{-- Wishlist Products --}}
    @if($wishlistItems->isNotEmpty())

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">

            @foreach($wishlistItems as $item)

                @php
                    $product = $item->product;

                    $variant = $product && $product->product_type === 'variable'
                        ? $product->variants->first()
                        : null;

                    $price = $variant ? $variant->price : $product?->price;

                    $salePrice = $variant
                        ? $variant->sale_price
                        : $product?->sale_price;

                    $hasDiscount = $price !== null
                        && $salePrice !== null
                        && (float) $salePrice > 0
                        && (float) $salePrice < (float) $price;

                    $finalPrice = $hasDiscount ? $salePrice : $price;

                    $image = $product?->images->first();
                @endphp

                @if($product)

                   <div data-wishlist-item
                    class="group bg-white border border-gray-100
                            rounded-xl overflow-hidden shadow-sm
                            hover:shadow-lg transition-all duration-300">

                        {{-- Product Image --}}
                        <div class="relative aspect-[4/3] bg-[#F3F6ED] overflow-hidden">

                            <a href="{{ url('/product/' . $product->slug) }}"
                               class="block w-full h-full">

                                @if($image)
                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover
                                               group-hover:scale-105 transition duration-300"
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
                                    data-wishlist-remove
                                  class="absolute top-2 right-2 z-10">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    title="Remove from wishlist"
                                    class="w-9 h-9 rounded-full bg-white
                                           border border-gray-200 shadow-md
                                           flex items-center justify-center
                                           hover:bg-red-50 hover:scale-110 transition">

                                    <svg class="w-5 h-5 text-red-600"
                                         viewBox="0 0 24 24"
                                         fill="currentColor"
                                         stroke="currentColor"
                                         stroke-width="1.5">

                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

                                    </svg>
                                </button>

                            </form>

                            {{-- Discount Badge --}}
                            @if($hasDiscount)
                                <span class="absolute bottom-2 left-2 bg-red-500
                                             text-white text-[10px] font-bold
                                             px-2 py-1 rounded-md">
                                    {{ round((($price - $salePrice) / $price) * 100) }}% OFF
                                </span>
                            @endif

                        </div>

                        {{-- Product Details --}}
                        <div class="p-2">

                            <a href="{{ url('/product/' . $product->slug) }}">
                               <h3 class="text-xs font-semibold text-gray-800
           line-clamp-2 min-h-8
           group-hover:text-[#24583B] transition">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            {{-- Price --}}
                            <div class="flex items-center gap-2 flex-wrap mt-2">

                                @if($finalPrice !== null)
                                    <span class="text-base font-bold text-[#24583B]">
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

                            {{-- View Product --}}
                            <a href="{{ url('/product/' . $product->slug) }}"
                              class="flex items-center justify-center gap-2
       w-full mt-2 py-2 px-2
       bg-[#24583B] text-white text-[11px] font-semibold rounded-lg">

                                View Product

                                <span>→</span>
                            </a>

                        </div>

                    </div>

                @endif

            @endforeach

        </div>

        {{-- Pagination --}}
        @if($wishlistItems->hasPages())
            <div class="pt-4 border-t border-gray-100">
                {{ $wishlistItems->links() }}
            </div>
        @endif

    @else

        {{-- Empty Wishlist --}}
        <div class="bg-white border border-gray-200 rounded-xl
                    text-center py-16 px-5">

            <div class="w-16 h-16 rounded-full bg-green-50
                        flex items-center justify-center mx-auto mb-4">

                <svg class="w-8 h-8 text-[#24583B]"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.5"
                          d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

                </svg>

            </div>

            <h2 class="text-lg font-semibold text-gray-800">
                Your wishlist is empty
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Explore our herbal products and save your favourites here.
            </p>

            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 mt-6 px-6 py-3
                      bg-[#24583B] text-white text-sm font-semibold
                      rounded-lg hover:bg-[#173D2B] transition">

                Continue Shopping
                <span>→</span>

            </a>

        </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-wishlist-remove]').forEach(form => {

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const card = form.closest('[data-wishlist-item]');

            button.disabled = true;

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
                    alert(data.message || 'Unable to remove product.');
                    button.disabled = false;
                    return;
                }

                card.remove();

                // Update wishlist total
                document.querySelectorAll('[data-wishlist-total]')
                    .forEach(element => {
                        element.textContent = data.wishlist_count;
                    });

                // Update header wishlist count
                document.querySelectorAll('[data-wishlist-count]')
                    .forEach(element => {
                        element.textContent = data.wishlist_count;

                        element.classList.toggle(
                            'hidden',
                            data.wishlist_count === 0
                        );

                        element.classList.toggle(
                            'flex',
                            data.wishlist_count > 0
                        );
                    });

                // Reload only when the current page becomes empty
                if (document.querySelectorAll('[data-wishlist-item]').length === 0) {
                    window.location.reload();
                }

            } catch (error) {
                alert('Something went wrong. Please try again.');
                button.disabled = false;
            }
        });

    });

});
</script>
@endpush
