
@extends('layouts.frontend')

@section('title', $category->name . ' | Sri Devi Herbals')

@section('meta_description', $category->description ?? 'Explore ' . $category->name . ' products at Sri Devi Herbals.')

@section('content')

<section class="max-w-7xl mx-auto px-5 py-10">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('categories.index') }}" class="hover:text-green-700">Categories</a>
        <span class="mx-2">/</span>
        <span class="text-[#24583B]">{{ $category->name }}</span>
    </div>

    <!-- Category Heading -->
    <div class="mb-10">
        <h1 class="text-3xl md:text-4xl font-bold text-[#23452F]">
            {{ $category->name }}
        </h1>

        @if($category->description)
            <p class="text-gray-500 mt-3 max-w-2xl">
                {{ $category->description }}
            </p>
        @endif

        <p class="text-sm text-gray-500 mt-3">
            {{ $products->total() }} products found
        </p>
    </div>

    <!-- Products -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">

        @forelse($products as $product)

            <div class="group border border-gray-100 rounded-2xl overflow-hidden bg-white hover:shadow-lg transition">

                <!-- Product Image -->
                <a href="{{ url('/product/' . $product->slug) }}"
                   class="block bg-[#F3F6ED] aspect-square overflow-hidden">

                    @if($product->images->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                        >
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="text-5xl">🌿</span>
                        </div>
                    @endif

                </a>

                <!-- Product Details -->
                <div class="p-4">

                    <h2 class="font-semibold text-gray-800 line-clamp-2">
                        <a href="{{ url('/product/' . $product->slug) }}"
                           class="hover:text-[#24583B]">
                            {{ $product->name }}
                        </a>
                    </h2>

                 <!-- Product Price -->
<div class="mt-3">

    @if($product->product_type === 'variable')

        @php
            $variant = $product->variants->first();
        @endphp

        @if($variant)

            @php
                $regularPrice = (float) $variant->price;
                $salePrice = (float) $variant->sale_price;

                $finalPrice = (
                    $salePrice > 0 && $salePrice < $regularPrice
                ) ? $salePrice : $regularPrice;
            @endphp

            <span class="font-bold text-[#24583B]">
                ₹{{ number_format($finalPrice, 2) }}
            </span>

            @if($finalPrice < $regularPrice)
                <span class="text-sm text-gray-400 line-through ml-2">
                    ₹{{ number_format($regularPrice, 2) }}
                </span>
            @endif

        @else

            <span class="text-sm text-gray-500">
                Price unavailable
            </span>

        @endif

    @else

        @php
            $regularPrice = (float) $product->price;
            $salePrice = (float) $product->sale_price;

            $finalPrice = (
                $salePrice > 0 && $salePrice < $regularPrice
            ) ? $salePrice : $regularPrice;
        @endphp

        <span class="font-bold text-[#24583B]">
            ₹{{ number_format($finalPrice, 2) }}
        </span>

        @if($finalPrice < $regularPrice)
            <span class="text-sm text-gray-400 line-through ml-2">
                ₹{{ number_format($regularPrice, 2) }}
            </span>
        @endif

    @endif

</div>

                </div>
            </div>

        @empty

            <div class="col-span-full text-center py-16">
                <div class="text-5xl mb-4">🌿</div>
                <h2 class="text-xl font-semibold text-gray-700">
                    No products available
                </h2>
                <p class="text-gray-500 mt-2">
                    We are adding products to this category soon.
                </p>
                <a href="{{ route('categories.index') }}"
                   class="inline-block mt-5 bg-[#24583B] text-white px-6 py-3 rounded-lg">
                    Explore Categories
                </a>
            </div>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $products->links() }}
    </div>

</section>

@endsection
