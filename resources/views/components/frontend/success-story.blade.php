
<section class="bg-[#F7F6EF] py-20 overflow-hidden">

    <div class="max-w-7xl mx-auto px-5">

        <!-- Heading -->
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-[#A17B3F] uppercase tracking-[4px] text-sm font-semibold">
                Our Inspiration
            </span>

            <h2 class="text-4xl md:text-5xl font-serif text-[#21452F] mt-4">
                Every Great Journey
                <span class="italic text-[#A17B3F]">Begins With a Dream</span>
            </h2>

            <p class="text-gray-600 mt-5 leading-8">
                From a small beginning to an inspiring entrepreneurial journey,
                discover the story behind Sri Devi Herbals.
            </p>
        </div>

        <!-- Founder Story -->
        <div class="grid md:grid-cols-2 gap-12 items-center">

            <div class="relative">
                <div class="absolute -top-5 -left-5 w-32 h-32 border border-[#B89A60] rounded-2xl"></div>

                <img
                    src="{{ asset('images/founder.jpg') }}"
                    alt="Founder of Sri Devi Herbals"
                    loading="lazy"
                    class="relative w-full h-[450px] object-cover rounded-2xl shadow-xl"
                >
            </div>

            <div>
                <span class="text-[#A17B3F] uppercase tracking-widest text-sm font-semibold">
                    The Founder
                </span>

                <h3 class="text-3xl md:text-4xl font-serif text-[#21452F] mt-4">
                    Vemula Sridevi
                </h3>

                <p class="text-gray-500 mt-2">
                    Founder & CEO – Sridevi Herbal & Co.
                </p>

                <p class="text-gray-600 leading-8 mt-6">
                    A journey driven by passion, dedication and the
                    belief in natural living. With a Diploma in Ayurveda
                    and Naturopathy, Sridevi began her entrepreneurial
                    journey with just four herbal products.
                </p>

                <p class="text-gray-600 leading-8 mt-4">
                    Through hard work and customer trust, that small
                    beginning grew into a brand offering more than
                    100 herbal products, supporting women resellers
                    and creating employment opportunities.
                </p>

                <div class="border-l-4 border-[#B89A60] pl-5 mt-8">
                    <p class="font-serif italic text-xl text-[#21452F]">
                        "A small beginning can create a remarkable journey."
                    </p>
                </div>

                <a href="{{ route('our-story') }}"
                   class="inline-block mt-8 bg-[#21452F] text-white px-8 py-4 rounded-full hover:bg-[#A17B3F] transition">
                    Read Our Story →
                </a>
            </div>

        </div>

        <!-- Achievement Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-20">

            @foreach([
                ['4', 'Products at the beginning'],
                ['100+', 'Herbal products'],
                ['25+', 'Employment opportunities'],
                ['100+', 'Women resellers supported']
            ] as $stat)

                <div class="bg-white rounded-2xl p-7 text-center shadow-sm">
                    <h3 class="text-4xl font-bold text-[#A17B3F]">
                        {{ $stat[0] }}
                    </h3>

                    <p class="text-gray-600 text-sm mt-3">
                        {{ $stat[1] }}
                    </p>
                </div>

            @endforeach

        </div>

        <!-- Journey Timeline -->
        <div id="our-journey" class="mt-24">

            <div class="text-center mb-12">
                <span class="text-[#A17B3F] uppercase tracking-widest text-sm">
                    Our Journey
                </span>

                <h3 class="text-3xl md:text-4xl font-serif text-[#21452F] mt-3">
                    From a Dream to a Growing Brand
                </h3>
            </div>

            <div class="grid md:grid-cols-4 gap-6">

                @foreach([
                    ['01', 'The Beginning', 'Started with four herbal products and a small roadside setup.'],
                    ['02', 'Growing the Collection', 'Expanded the range to more than 100 herbal products.'],
                    ['03', 'Building Opportunities', 'Established manufacturing operations and supported women resellers.'],
                    ['04', 'A Growing Brand', 'Built a retail presence and continued growing through customer trust.']
                ] as $step)

                    <div class="bg-white p-7 rounded-2xl border border-[#E9E4D8]">
                        <span class="text-3xl font-serif text-[#A17B3F]">
                            {{ $step[0] }}
                        </span>

                        <h4 class="text-lg font-bold text-[#21452F] mt-5">
                            {{ $step[1] }}
                        </h4>

                        <p class="text-sm text-gray-600 leading-7 mt-3">
                            {{ $step[2] }}
                        </p>
                    </div>

                @endforeach

            </div>

        </div>

    </div>

</section>
