
@extends('layouts.frontend')

@section('title', 'Our Story | Sri Devi Herbals')

@section('meta_description', 'Discover the inspiring journey, vision and achievements behind Sri Devi Herbals.')

@section('content')

<!-- HERO -->
<section class="bg-[#F3F6ED] py-20">
    <div class="max-w-7xl mx-auto px-5 text-center">

        <span class="text-sm uppercase tracking-[4px] text-[#A17B3F] font-semibold">
            The Story Behind Our Brand
        </span>

        <h1 class="text-4xl md:text-6xl font-serif text-[#21452F] mt-5">
            Our Journey,
            <span class="italic text-[#A17B3F]">Our Passion</span>
        </h1>

        <p class="max-w-2xl mx-auto text-gray-600 leading-8 mt-6">
            Every successful journey starts with a dream.
            Discover how Sri Devi Herbals began and the vision
            that continues to inspire us.
        </p>

    </div>
</section>

<!-- FOUNDER STORY -->
<section class="max-w-7xl mx-auto px-5 py-20">

    <div class="grid md:grid-cols-2 gap-14 items-center">

        <div>
            <img
                src="{{ asset('images/founder.jpg') }}"
                alt="Sri Devi Herbals founder"
                class="w-full h-[500px] object-cover rounded-3xl shadow-xl"
            >
        </div>

        <div>
            <span class="text-sm uppercase tracking-widest text-[#A17B3F] font-semibold">
                Meet Our Founder
            </span>

            <h2 class="text-4xl font-serif text-[#21452F] mt-4">
                Vemula Sridevi
            </h2>

            <p class="text-gray-500 mt-2">
                Founder & CEO – Sridevi Herbal & Co.
            </p>

            <p class="text-gray-600 leading-8 mt-7">
                A journey inspired by passion, determination and
                the belief in nature-inspired living.
            </p>

            <p class="text-gray-600 leading-8 mt-4">
                Beginning with just four herbal products,
                the business grew into a collection of more
                than 100 products.
            </p>

            <p class="text-gray-600 leading-8 mt-4">
                Today, the brand continues its journey by
                creating opportunities and supporting women
                entrepreneurs.
            </p>
        </div>

    </div>

</section>

<!-- ACHIEVEMENTS -->
<section class="bg-[#21452F] py-20 text-white">

    <div class="max-w-7xl mx-auto px-5">

        <div class="text-center mb-14">
            <span class="text-[#D6B879] uppercase tracking-widest text-sm">
                Our Achievements
            </span>

            <h2 class="text-4xl font-serif mt-4">
                A Journey of Growth
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">

            @foreach([
                ['4', 'Initial Products'],
                ['100+', 'Herbal Products'],
                ['25+', 'Employment Opportunities'],
                ['100+', 'Women Resellers']
            ] as $stat)

                <div>
                    <h3 class="text-4xl md:text-5xl font-bold text-[#D6B879]">
                        {{ $stat[0] }}
                    </h3>

                    <p class="text-gray-200 mt-4 text-sm">
                        {{ $stat[1] }}
                    </p>
                </div>

            @endforeach

        </div>

    </div>

</section>

<!-- VISION -->
<section class="max-w-5xl mx-auto px-5 py-24 text-center">

    <span class="text-[#A17B3F] uppercase tracking-widest text-sm">
        Our Vision
    </span>

    <h2 class="text-3xl md:text-5xl font-serif text-[#21452F] mt-5">
        Bringing Nature-Inspired Care Into Every Home
    </h2>

    <p class="text-gray-600 leading-8 mt-7">
        Our vision is to continue growing through quality,
        dedication and meaningful opportunities for people
        who share our passion for herbal products.
    </p>

    <a href="{{ route('home') }}"
       class="inline-block mt-10 bg-[#21452F] text-white px-9 py-4 rounded-full hover:bg-[#A17B3F] transition">
        Explore Our Products →
    </a>

</section>

@endsection
