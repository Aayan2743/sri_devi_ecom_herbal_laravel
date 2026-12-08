



@forelse($categories as $category)

    <section class="max-w-7xl mx-auto px-5 py-10"
             id="{{ $category->slug }}">

        {{-- Category Heading --}}
        <div class="flex justify-between items-center mb-6">

            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-[#23452F]">
                    {{ $category->name }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Explore our {{ strtolower($category->name) }} collection
                </p>
            </div>

            <a href="{{ url('/category/' . $category->slug) }}"
               class="text-sm font-semibold text-[#24583B] hover:underline">
                View All →
            </a>

        </div>

        {{-- Products Grid --}}
        @if($category->products->isNotEmpty())

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

                @foreach($category->products as $product)

                    @php
                        $variant = $product->product_type === 'variable'
                            ? $product->variants->first()
                            : null;

                        $price = $variant
                            ? $variant->price
                            : $product->price;

                        $salePrice = $variant
                            ? $variant->sale_price
                            : $product->sale_price;

                        $hasDiscount = $salePrice !== null
                            && (float) $salePrice > 0
                            && (float) $salePrice < (float) $price;

                        $finalPrice = $hasDiscount ? $salePrice : $price;

                        $image = $product->images->first();
                    @endphp

                
<div class="group bg-white border border-gray-100 rounded-2xl
            overflow-hidden shadow-sm hover:shadow-xl
            hover:-translate-y-1 transition-all duration-300">

    {{-- Product Image --}}
    <div class="relative bg-[#F3F6ED] aspect-square overflow-hidden">

        <a href="{{ url('/product/' . $product->slug) }}"
           class="block w-full h-full">

            @if($image)
                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="{{ $image->alt_text ?: $product->name }}"
                    loading="lazy"
                    class="w-full h-full object-cover
                           group-hover:scale-105 transition duration-500"
                >
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <span class="text-5xl">🌿</span>
                </div>
            @endif

        </a>

        {{-- Discount Badge --}}
        @if($hasDiscount)
            <span class="absolute top-3 left-3 bg-red-500
                         text-white text-[10px] font-bold
                         px-2.5 py-1 rounded-full shadow-sm">
                {{ round((($price - $salePrice) / $price) * 100) }}% OFF
            </span>
        @endif

        {{-- Wishlist --}}
     {{-- Wishlist --}}
@auth('customer')
    @php
        $isWishlisted = in_array(
            $product->id,
            $wishlistProductIds ?? []
        );
    @endphp

   <form method="POST"
      action="{{ $isWishlisted
        ? route('customer.wishlist.destroy', $product->id)
        : route('customer.wishlist.store', $product->id) }}"
      data-wishlist-form
      data-store-url="{{ route('customer.wishlist.store', $product->id) }}"
      data-destroy-url="{{ route('customer.wishlist.destroy', $product->id) }}"
      data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
      class="absolute top-3 right-3 z-10">

    @csrf

    @if($isWishlisted)
        @method('DELETE')
    @endif

    <button type="submit"
            data-wishlist-button
            class="w-10 h-10 rounded-full bg-white border border-gray-200 shadow-lg flex items-center justify-center hover:scale-110 hover:bg-red-50 transition-all duration-200">

        <svg data-wishlist-icon
             class="w-5 h-5 {{ $isWishlisted ? 'text-red-600' : 'text-red-500' }}"
             viewBox="0 0 24 24"
             fill="{{ $isWishlisted ? 'currentColor' : 'none' }}"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

        </svg>
    </button>
</form>
@endauth

    </div>

    {{-- Product Details --}}
    <div class="p-3 sm:p-4">

        <a href="{{ url('/product/' . $product->slug) }}">
            <h3 class="text-sm sm:text-base font-semibold
                       text-gray-800 line-clamp-2 min-h-10
                       group-hover:text-[#24583B] transition">
                {{ $product->name }}
            </h3>
        </a>

        {{-- Price --}}
        <div class="flex items-center gap-2 flex-wrap mt-3">

            <span class="text-lg font-bold text-[#24583B]">
                ₹{{ number_format((float) $finalPrice, 2) }}
            </span>

            @if($hasDiscount)
                <span class="text-xs text-gray-400 line-through">
                    ₹{{ number_format((float) $price, 2) }}
                </span>
            @endif

        </div>

        {{-- View Product --}}
        <a href="{{ url('/product/' . $product->slug) }}"
           class="flex items-center justify-center gap-2
                  w-full mt-4 py-2.5 px-3
                  bg-[#24583B] text-white text-sm font-semibold
                  rounded-xl hover:bg-[#173D2B] transition">

            View Product

            <span>→</span>
        </a>

    </div>

</div>

                @endforeach

            </div>

        @else

            <p class="text-gray-500 text-sm">
                Products will be available soon.
            </p>

        @endif

    </section>

@empty

    <section class="max-w-7xl mx-auto px-5 py-10">
        <p class="text-gray-500">
            No categories available.
        </p>
    </section>

@endforelse


@once
    @push('scripts')
        <script>
            document.addEventListener('submit', async function (e) {

                const form = e.target.closest('[data-wishlist-form]');

                if (!form) return;

                e.preventDefault();

                const button = form.querySelector('[data-wishlist-button]');
                const icon = form.querySelector('[data-wishlist-icon]');

                if (button.disabled) return;

                const isWishlisted = form.dataset.wishlisted === '1';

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
                        alert(data.message || 'Wishlist update failed.');
                        return;
                    }

                    if (isWishlisted) {

                        // Remove from wishlist
                        form.dataset.wishlisted = '0';
                        form.action = form.dataset.storeUrl;

                        form.querySelector('[name="_method"]')?.remove();

                        icon.setAttribute('fill', 'none');
                        icon.classList.remove('text-red-600');
                        icon.classList.add('text-red-500');

                        button.title = 'Add to wishlist';

                    } else {

                        // Add to wishlist
                        form.dataset.wishlisted = '1';
                        form.action = form.dataset.destroyUrl;

                        const method = document.createElement('input');
                        method.type = 'hidden';
                        method.name = '_method';
                        method.value = 'DELETE';

                        form.appendChild(method);

                        icon.setAttribute('fill', 'currentColor');
                        icon.classList.remove('text-red-500');
                        icon.classList.add('text-red-600');

                        button.title = 'Remove from wishlist';
                    }

                    // Update wishlist count
                    document.querySelectorAll('[data-wishlist-count]').forEach(element => {
                        element.textContent = data.wishlist_count;
                        element.classList.toggle('hidden', data.wishlist_count <= 0);
                    });

                } catch (error) {
                    console.error(error);
                    alert('Something went wrong. Please try again.');
                } finally {
                    button.disabled = false;
                }
            });
        </script>
    @endpush
@endonce

