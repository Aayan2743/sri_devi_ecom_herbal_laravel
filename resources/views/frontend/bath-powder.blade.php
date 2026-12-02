
@extends('layouts.frontend')

@section('title', 'Herbal Bath Powder | Traditional Herbal Care - Sri Devi Herbals')

@section('meta_description', 'Discover traditional herbal bath powder made with carefully selected botanical ingredients. Explore the story, ingredients and bathing ritual at Sri Devi Herbals.')

@section('content')

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-[#F3F5E9]">
    <div class="max-w-7xl mx-auto px-5 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">

        <div>
            <span class="inline-block bg-white text-[#47734D] px-4 py-2 rounded-full text-xs tracking-widest uppercase mb-6">
                The Traditional Bathing Ritual
            </span>

            <h1 class="text-4xl md:text-6xl font-serif font-semibold text-[#234A32] leading-tight">
                Rediscover the
                <span class="italic text-[#9A773D]">beauty</span>
                of a natural bath.
            </h1>

            <p class="mt-6 text-gray-600 leading-8 max-w-lg">
                Inspired by traditional Indian bathing rituals, explore the world
                of herbal bath powders and botanical ingredients.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">
                <a href="#shop"
                   class="bg-[#24583B] text-white px-7 py-4 rounded-full hover:bg-[#183F29] transition">
                    Explore Bath Powder →
                </a>

                <a href="#ingredients"
                   class="border border-[#24583B] text-[#24583B] px-7 py-4 rounded-full hover:bg-white transition">
                    Discover Ingredients
                </a>
            </div>

            <div class="mt-10 flex items-center gap-5 text-sm text-gray-500">
                <span>🌿 Botanical inspiration</span>
                <span>•</span>
                <span>Traditional care</span>
            </div>
        </div>

        <div class="relative">
            <div class="absolute inset-0 bg-[#DCE5D1] rounded-[45%] rotate-6"></div>
            <img
                src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1000&q=85"
                alt="Natural skincare and botanical ingredients"
                class="relative w-full h-[420px] md:h-[550px] object-cover rounded-[45%] shadow-xl">
        </div>

    </div>
</section>


<!-- INTRODUCTION -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <span class="text-[#9A773D] uppercase tracking-[4px] text-xs">
            Our Inspiration
        </span>

        <h2 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-5">
            A tradition worth rediscovering
        </h2>

        <p class="text-gray-600 leading-8 mt-7">
            Long before modern bathing products became common, families
            across India prepared bathing powders using ingredients found
            in nature. Herbs, flowers, seeds and roots were part of traditional
            personal-care rituals.
        </p>

        <p class="text-gray-600 leading-8 mt-4">
            At Sri Devi Herbals, we celebrate this heritage and bring the
            inspiration of traditional botanical care into today's lifestyle.
        </p>

        <div class="w-20 h-1 bg-[#B69A62] mx-auto mt-9 rounded-full"></div>
    </div>
</section>


<!-- INGREDIENTS -->
<section id="ingredients" class="py-20 bg-[#F7F8F1]">
    <div class="max-w-7xl mx-auto px-5">

        <div class="text-center mb-14">
            <span class="text-[#9A773D] uppercase tracking-[4px] text-xs">
                From Nature
            </span>

            <h2 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-4">
                Inspired by herbal ingredients
            </h2>

            <p class="text-gray-500 mt-4">
                Discover botanicals traditionally used in Indian personal care.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">

            @php
                $ingredients = [
                    ['name' => 'Neem', 'icon' => '🌿', 'desc' => 'A traditional botanical ingredient'],
                    ['name' => 'Turmeric', 'icon' => '🌼', 'desc' => 'Known for its golden colour'],
                    ['name' => 'Rose', 'icon' => '🌹', 'desc' => 'A fragrant floral ingredient'],
                    ['name' => 'Fenugreek', 'icon' => '🌱', 'desc' => 'Traditionally used in herbal care'],
                    ['name' => 'Vetiver', 'icon' => '🌾', 'desc' => 'An aromatic natural root'],
                    ['name' => 'Amla', 'icon' => '🍃', 'desc' => 'A well-known Indian botanical'],
                ];
            @endphp

            @foreach($ingredients as $ingredient)
                <div class="bg-white rounded-2xl p-6 text-center shadow-sm hover:shadow-lg hover:-translate-y-1 transition">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#EEF3E7] flex items-center justify-center text-3xl">
                        {{ $ingredient['icon'] }}
                    </div>

                    <h3 class="font-semibold text-[#24583B] mt-4">
                        {{ $ingredient['name'] }}
                    </h3>

                    <p class="text-xs text-gray-500 mt-2 leading-5">
                        {{ $ingredient['desc'] }}
                    </p>
                </div>
            @endforeach

        </div>
    </div>
</section>


<!-- BENEFITS / EXPERIENCE -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-14 items-center">

        <div>
            <img
                src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=1000&q=85"
                alt="Botanical skincare products"
                class="w-full h-[450px] object-cover rounded-3xl">
        </div>

        <div>
            <span class="text-[#9A773D] uppercase tracking-[4px] text-xs">
                The Experience
            </span>

            <h2 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-4 leading-tight">
                Make your daily bath a mindful ritual.
            </h2>

            <p class="text-gray-600 leading-8 mt-6">
                A traditional bath powder is generally prepared by mixing
                the powder with a suitable liquid to form a paste.
                The exact preparation depends on the product instructions.
            </p>

            <div class="space-y-5 mt-8">

                <div class="flex gap-4">
                    <span class="w-10 h-10 shrink-0 rounded-full bg-[#EEF3E7] flex items-center justify-center">01</span>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Prepare</h3>
                        <p class="text-sm text-gray-500 mt-1">Take the recommended quantity of bath powder.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="w-10 h-10 shrink-0 rounded-full bg-[#EEF3E7] flex items-center justify-center">02</span>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Mix</h3>
                        <p class="text-sm text-gray-500 mt-1">Mix with the liquid specified on the product label.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="w-10 h-10 shrink-0 rounded-full bg-[#EEF3E7] flex items-center justify-center">03</span>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Use</h3>
                        <p class="text-sm text-gray-500 mt-1">Follow the product directions and rinse thoroughly.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- TRADITIONAL STORY BANNER -->
<section class="bg-[#234A32] text-white py-20">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <span class="text-[#D9C18D] uppercase tracking-[4px] text-xs">
            Sri Devi Herbals
        </span>

        <h2 class="text-3xl md:text-5xl font-serif mt-6 leading-tight">
            Old traditions. Thoughtful care. A natural connection.
        </h2>

        <p class="text-green-100 leading-8 mt-6">
            We believe that traditional botanical knowledge deserves
            thoughtful presentation, quality ingredients and responsible care.
        </p>

        <a href="{{ route('our-story') }}"
           class="inline-block mt-8 bg-white text-[#24583B] px-8 py-4 rounded-full font-medium hover:bg-[#F3F5E9] transition">
            Discover Our Story →
        </a>
    </div>
</section>


<!-- SHOP PRODUCT -->
<section id="shop" class="py-20 bg-[#F7F8F1]">
    <div class="max-w-7xl mx-auto px-5">

        <div class="text-center mb-12">
            <span class="text-[#9A773D] uppercase tracking-[4px] text-xs">
                Shop Sri Devi Herbals
            </span>

            <h2 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-4">
                Explore our bath powder
            </h2>

            <p class="text-gray-500 mt-4">
                Bring a traditional bathing ritual into your daily routine.
            </p>
        </div>

        <div class="max-w-4xl mx-auto bg-white rounded-3xl overflow-hidden shadow-sm grid md:grid-cols-2">

            <div class="bg-[#EEF3E7] p-8 flex items-center justify-center">
                <img
                    src="https://placehold.co/600x650/e8eee2/24583b?text=Sri+Devi+Bath+Powder"
                    alt="Sri Devi Herbal Bath Powder product"
                    class="w-full max-w-sm rounded-2xl">
            </div>

            <div class="p-8 md:p-12 flex flex-col justify-center">
                <span class="text-xs uppercase tracking-widest text-[#9A773D]">
                    Traditional Herbal Care
                </span>

                <h3 class="text-3xl font-serif text-[#234A32] mt-4">
                    Herbal Bath Powder
                </h3>

                <p class="text-gray-500 leading-7 mt-4">
                    Explore our bath powder and check its ingredients,
                    available sizes and product directions.
                </p>

                <div class="mt-7">
                    <p class="text-sm text-gray-500">
                        Product price
                    </p>
                    <p class="text-2xl font-bold text-[#24583B]">
                        Price coming soon
                    </p>
                </div>

                <a href="{{ url('/products') }}"
                   class="mt-8 text-center bg-[#24583B] text-white py-4 rounded-full hover:bg-[#183F29] transition">
                    Explore Products →
                </a>
            </div>

        </div>
    </div>
</section>


<!-- FAQ -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-5">

        <div class="text-center mb-12">
            <span class="text-[#9A773D] uppercase tracking-[4px] text-xs">
                Need to Know
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#234A32] mt-4">
                Frequently asked questions
            </h2>
        </div>

        <div class="space-y-4">

            @php
                $faqs = [
                    ['q' => 'What is herbal bath powder?', 'a' => 'It is a traditional bathing preparation made using powdered botanical ingredients. The exact ingredients vary by formulation.'],
                    ['q' => 'How do I prepare bath powder?', 'a' => 'Follow the preparation and usage instructions printed on your specific product label.'],
                    ['q' => 'Can I use bath powder every day?', 'a' => 'Usage depends on the formulation and your skin. Follow the label instructions and stop using it if irritation occurs.'],
                    ['q' => 'Can babies use herbal bath powder?', 'a' => 'Babies have delicate skin. Do not use a regular bath powder on a baby unless the product is specifically intended for babies and a paediatrician confirms it is suitable.'],
                ];
            @endphp

            @foreach($faqs as $faq)
                <details class="group border border-gray-200 rounded-xl p-5">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-[#24583B] list-none">
                        {{ $faq['q'] }}
                        <span class="text-xl group-open:rotate-45 transition">+</span>
                    </summary>

                    <p class="text-gray-500 leading-7 mt-4 text-sm">
                        {{ $faq['a'] }}
                    </p>
                </details>
            @endforeach

        </div>
    </div>
</section>

@endsection
