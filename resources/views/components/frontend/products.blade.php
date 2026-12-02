
@php
$categories = [
    [
        'name' => 'Hair Care',
        'slug' => 'hair-care',
        'products' => [
            ['name'=>'Herbal Hair Oil','price'=>249,'old_price'=>299],
            ['name'=>'Herbal Shampoo','price'=>199,'old_price'=>249],
            ['name'=>'Hair Mask','price'=>299,'old_price'=>349],
            ['name'=>'Hair Conditioner','price'=>220,'old_price'=>280],
            ['name'=>'Herbal Hair Powder','price'=>180,'old_price'=>220],
            ['name'=>'Hair Serum','price'=>350,'old_price'=>399],
        ]
    ],
    [
        'name' => 'Skin Care',
        'slug' => 'skin-care',
        'products' => [
            ['name'=>'Face Cream','price'=>249,'old_price'=>299],
            ['name'=>'Aloe Vera Gel','price'=>180,'old_price'=>220],
            ['name'=>'Herbal Face Wash','price'=>199,'old_price'=>249],
            ['name'=>'Skin Toner','price'=>220,'old_price'=>280],
            ['name'=>'Body Lotion','price'=>299,'old_price'=>349],
            ['name'=>'Herbal Scrub','price'=>250,'old_price'=>300],
        ]
    ],
    [
        'name' => 'Hair Oil',
        'slug' => 'hair-oil',
        'products' => [
            ['name'=>'Coconut Hair Oil','price'=>199,'old_price'=>249],
            ['name'=>'Amla Hair Oil','price'=>249,'old_price'=>299],
            ['name'=>'Bhringraj Oil','price'=>299,'old_price'=>349],
            ['name'=>'Onion Hair Oil','price'=>220,'old_price'=>270],
            ['name'=>'Neem Hair Oil','price'=>180,'old_price'=>220],
            ['name'=>'Herbal Hair Oil','price'=>350,'old_price'=>399],
        ]
    ],
    [
        'name' => 'Face Care',
        'slug' => 'face-care',
        'products' => [
            ['name'=>'Face Serum','price'=>299,'old_price'=>349],
            ['name'=>'Face Pack','price'=>199,'old_price'=>249],
            ['name'=>'Herbal Face Cream','price'=>250,'old_price'=>300],
            ['name'=>'Face Scrub','price'=>180,'old_price'=>220],
            ['name'=>'Face Cleanser','price'=>220,'old_price'=>270],
            ['name'=>'Face Gel','price'=>199,'old_price'=>249],
        ]
    ],
    [
        'name' => 'Herbal Soap',
        'slug' => 'herbal-soap',
        'products' => [
            ['name'=>'Neem Soap','price'=>80,'old_price'=>100],
            ['name'=>'Aloe Vera Soap','price'=>90,'old_price'=>120],
            ['name'=>'Turmeric Soap','price'=>100,'old_price'=>130],
            ['name'=>'Sandal Soap','price'=>110,'old_price'=>140],
            ['name'=>'Rose Soap','price'=>90,'old_price'=>120],
            ['name'=>'Herbal Bath Soap','price'=>120,'old_price'=>150],
        ]
    ],
    [
        'name' => 'Body Care',
        'slug' => 'body-care',
        'products' => [
            ['name'=>'Body Lotion','price'=>249,'old_price'=>299],
            ['name'=>'Body Wash','price'=>199,'old_price'=>249],
            ['name'=>'Body Scrub','price'=>220,'old_price'=>270],
            ['name'=>'Body Butter','price'=>299,'old_price'=>349],
            ['name'=>'Hand Cream','price'=>150,'old_price'=>190],
            ['name'=>'Foot Cream','price'=>180,'old_price'=>220],
        ]
    ],
    [
        'name' => 'Wellness',
        'slug' => 'wellness',
        'products' => [
            ['name'=>'Herbal Wellness Pack','price'=>299,'old_price'=>349],
            ['name'=>'Herbal Powder','price'=>180,'old_price'=>220],
            ['name'=>'Herbal Tea','price'=>199,'old_price'=>249],
            ['name'=>'Herbal Bath Mix','price'=>150,'old_price'=>190],
            ['name'=>'Natural Wellness Oil','price'=>250,'old_price'=>300],
            ['name'=>'Herbal Care Kit','price'=>399,'old_price'=>499],
        ]
    ],
];
@endphp

@foreach($categories as $category)

<section class="max-w-7xl mx-auto px-5 py-10"
         id="{{ $category['slug'] }}">

    <!-- Category Heading -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-[#23452F]">
                {{ $category['name'] }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Explore our {{ strtolower($category['name']) }} collection
            </p>
        </div>

        <a href="{{ url('/category/'.$category['slug']) }}"
           class="text-sm font-semibold text-[#24583B] hover:underline">
            View All →
        </a>

    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

        @foreach($category['products'] as $index => $product)

        <div class="bg-white border border-gray-100 rounded-xl
                    overflow-hidden hover:shadow-lg transition">

            <!-- Product Image Placeholder -->
            <div class="relative bg-[#F3F6ED] aspect-square
                        flex items-center justify-center">

                <img
                    src="https://placehold.co/400x400/e8eee2/24583b?text={{ urlencode($product['name']) }}"
                    alt="{{ $product['name'] }}"
                    loading="lazy"
                    class="w-full h-full object-cover"
                >

                <span class="absolute top-2 left-2 bg-red-500
                             text-white text-[10px] px-2 py-1 rounded">
                    {{ round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) }}% OFF
                </span>

            </div>

            <!-- Product Details -->
            <div class="p-3">

                <h3 class="text-sm font-semibold text-gray-800 line-clamp-2 min-h-10">
                    {{ $product['name'] }}
                </h3>

                <div class="flex flex-wrap items-center gap-2 mt-2">

                    <span class="font-bold text-[#24583B]">
                        ₹{{ number_format($product['price'], 2) }}
                    </span>

                    <span class="text-xs text-gray-400 line-through">
                        ₹{{ number_format($product['old_price'], 2) }}
                    </span>

                </div>

                <button type="button"
                    class="w-full mt-3 bg-[#24583B] text-white
                           text-xs py-2.5 rounded-lg
                           hover:bg-[#173D2B] transition">
                    Add to Cart
                </button>

            </div>

        </div>

        @endforeach

    </div>

</section>

@endforeach
