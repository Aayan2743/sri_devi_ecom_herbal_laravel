
@extends('layouts.frontend')

@section('title', 'All Categories | Sri Devi Herbals')

@section('meta_description', 'Explore all herbal hair care, skin care and wellness categories at Sri Devi Herbals.')

@section('content')

<section class="max-w-7xl mx-auto px-5 py-12">

    <div class="text-center mb-10">
        <span class="text-xs uppercase tracking-widest text-[#A17B3F] font-semibold">
            Explore Our Collection
        </span>

        <h1 class="text-3xl md:text-4xl font-bold text-[#23452F] mt-3">
            All Categories
        </h1>

        <p class="text-gray-500 mt-3">
            Discover our complete collection of natural herbal products.
        </p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">

        @forelse($categories as $category)

            <a href="{{ url('/category/' . $category->slug) }}"
               class="group text-center">

                <div class="aspect-square w-full bg-[#F3F6ED]
                    border border-[#E4EBDD] rounded-2xl
                    overflow-hidden transition-all duration-300
                    group-hover:shadow-lg group-hover:-translate-y-1">

                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="text-4xl">🌿</span>
                        </div>
                    @endif

                </div>

                <h2 class="text-sm font-semibold text-gray-700 mt-3
                    group-hover:text-[#24583B]">
                    {{ $category->name }}
                </h2>

                @if($category->description)
                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                        {{ $category->description }}
                    </p>
                @endif

            </a>

        @empty

            <p class="col-span-full text-center text-gray-500 py-10">
                No categories available.
            </p>

        @endforelse

    </div>

</section>

@endsection
