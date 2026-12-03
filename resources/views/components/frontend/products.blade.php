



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

                    <div class="bg-white border border-gray-100 rounded-xl
                                overflow-hidden hover:shadow-lg transition">

                        {{-- Product Image --}}
                        <div class="relative bg-[#F3F6ED] aspect-square">

                            @if($image)
                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $image->alt_text ?: $product->name }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    No Image
                                </div>
                            @endif

                            @if($hasDiscount)
                                @php
                                    $discount = round(
                                        (($price - $salePrice) / $price) * 100
                                    );
                                @endphp

                                <span class="absolute top-2 left-2 bg-red-500
                                             text-white text-[10px] px-2 py-1 rounded">
                                    {{ $discount }}% OFF
                                </span>
                            @endif

                        </div>

                        {{-- Product Details --}}
                        <div class="p-3">

                            <h3 class="text-sm font-semibold text-gray-800
                                       line-clamp-2 min-h-10">
                                {{ $product->name }}
                            </h3>

                            <div class="flex flex-wrap items-center gap-2 mt-2">

                                <span class="font-bold text-[#24583B]">
                                    ₹{{ number_format((float) $finalPrice, 2) }}
                                </span>

                                @if($hasDiscount)
                                    <span class="text-xs text-gray-400 line-through">
                                        ₹{{ number_format((float) $price, 2) }}
                                    </span>
                                @endif

                            </div>

                            <a href="{{ url('/product/' . $product->slug) }}"
                               class="block text-center w-full mt-3 bg-[#24583B]
                                      text-white text-xs py-2.5 rounded-lg
                                      hover:bg-[#173D2B] transition">
                                View Product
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

