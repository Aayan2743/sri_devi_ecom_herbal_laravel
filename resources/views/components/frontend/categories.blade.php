<section id="categories" class="max-w-7xl mx-auto px-5 py-12">

    <!-- Section Heading -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <span class="text-xs uppercase tracking-widest text-[#A17B3F] font-semibold">
                Explore Our Collection 
            </span>

            <h2 class="text-2xl md:text-3xl font-bold text-[#23452F] mt-2">
                Shop By Category
            </h2>
        </div>

        <a href="{{ route('categories.index') }}"
           class="text-sm font-semibold text-[#24583B] hover:underline">
            View All →
        </a>
    </div>

    <!-- Dynamic Categories -->
    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">

        @forelse($categories as $category)

            <a href="{{ url('/category/' . $category->slug) }}"
               class="group text-center">

                <div class="aspect-square max-w-[120px] mx-auto
                    bg-[#F3F6ED] border border-[#E4EBDD]
                    rounded-2xl flex items-center justify-center
                    overflow-hidden
                    transition-all duration-300
                    group-hover:bg-[#24583B]
                    group-hover:shadow-lg
                    group-hover:-translate-y-1">

                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <span class="text-3xl">🌿</span>
                    @endif

                </div>

                <h3 class="text-xs md:text-sm font-semibold
                    text-gray-700 mt-3
                    group-hover:text-[#24583B]">
                    {{ $category->name }}
                </h3>

            </a>

        @empty

            <p class="col-span-full text-center text-gray-500 py-6">
                No categories available.
            </p>

        @endforelse

    </div>

</section>