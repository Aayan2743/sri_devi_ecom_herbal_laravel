
<section class="relative w-full overflow-hidden bg-[#F3F6ED]">

    @if(isset($banners) && $banners->isNotEmpty())

        <div id="heroCarousel" class="relative">

            <!-- DYNAMIC BANNERS -->
            @foreach($banners as $index => $banner)

                <div class="hero-slide {{ $index === 0 ? '' : 'hidden' }}"
                     data-slide="{{ $index }}">

                    <div class="max-w-7xl mx-auto px-6 py-12 md:py-16 grid md:grid-cols-2 gap-10 items-center">

                        <!-- BANNER CONTENT -->
                        <div>

                            @if($banner->subtitle)
                                <span class="text-sm uppercase tracking-widest text-[#A17B3F] font-semibold">
                                    {{ $banner->subtitle }}
                                </span>
                            @endif

                            <h2 class="text-4xl md:text-6xl font-bold text-[#23452F] mt-5 leading-tight">
                                {{ $banner->title }}
                            </h2>

                            @if($banner->button_text && $banner->button_url)
                                <a href="{{ $banner->button_url }}"
                                   target="{{ $banner->target }}"
                                   @if($banner->target === '_blank') rel="noopener noreferrer" @endif
                                   class="inline-block mt-7 px-8 py-4 bg-[#24583B] text-white rounded-full hover:bg-[#173D2B] transition">

                                    {{ $banner->button_text }} →

                                </a>
                            @endif

                        </div>

                        <!-- BANNER IMAGE -->
                        <picture>

                            @if($banner->mobile_image)
                                <source
                                    media="(max-width: 767px)"
                                    srcset="{{ asset('storage/' . $banner->mobile_image) }}">
                            @endif

                            <img
                                src="{{ asset('storage/' . $banner->desktop_image) }}"
                                alt="{{ $banner->alt_text ?: $banner->title }}"
                                class="w-full h-[300px] md:h-[430px] object-cover rounded-3xl"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                @if($index === 0)
                                    fetchpriority="high"
                                @endif
                            >

                        </picture>

                    </div>
                </div>

            @endforeach

            <!-- PREVIOUS BUTTON -->
            @if($banners->count() > 1)

                <button type="button"
                    id="prevSlide"
                    aria-label="Previous slide"
                    class="absolute left-3 md:left-8 top-1/2 -translate-y-1/2 bg-white shadow-lg w-10 h-10 md:w-12 md:h-12 rounded-full hover:bg-gray-100">

                    ❮

                </button>

                <!-- NEXT BUTTON -->
                <button type="button"
                    id="nextSlide"
                    aria-label="Next slide"
                    class="absolute right-3 md:right-8 top-1/2 -translate-y-1/2 bg-white shadow-lg w-10 h-10 md:w-12 md:h-12 rounded-full hover:bg-gray-100">

                    ❯

                </button>

                <!-- DYNAMIC INDICATORS -->
                <div id="slideIndicators"
                    class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2">

                    @foreach($banners as $index => $banner)

                        <button type="button"
                            data-slide-to="{{ $index }}"
                            aria-label="Go to slide {{ $index + 1 }}"
                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            class="h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-[#24583B]' : 'w-2 bg-gray-400' }}">
                        </button>

                    @endforeach

                </div>

            @endif

        </div>

    @else

        <!-- FALLBACK WHEN NO ACTIVE BANNERS EXIST -->
        <div class="max-w-7xl mx-auto px-6 py-16 text-center">

            <span class="text-sm uppercase tracking-widest text-[#A17B3F] font-semibold">
                Welcome to Sri Devi Herbals
            </span>

            <h2 class="text-4xl md:text-6xl font-bold text-[#23452F] mt-5">
                Discover The Power Of
                <span class="text-[#A17B3F]">Herbal Care</span>
            </h2>

            <p class="text-gray-600 mt-5">
                Explore nature-inspired herbal products for your everyday beauty and wellness.
            </p>

            <a href="#products"
               class="inline-block mt-7 px-8 py-4 bg-[#24583B] text-white rounded-full">

                Shop Now →

            </a>

        </div>

    @endif

</section>

@if(isset($banners) && $banners->count() > 1)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const carousel = document.getElementById('heroCarousel');

    if (!carousel) return;

    const slides = carousel.querySelectorAll('.hero-slide');
    const indicators = carousel.querySelectorAll('[data-slide-to]');

    const prevButton = document.getElementById('prevSlide');
    const nextButton = document.getElementById('nextSlide');

    let currentIndex = 0;
    let autoSlide;

    function showSlide(index) {

        slides[currentIndex].classList.add('hidden');

        indicators[currentIndex].classList.remove(
            'w-7', 'bg-[#24583B]'
        );

        indicators[currentIndex].classList.add(
            'w-2', 'bg-gray-400'
        );

        indicators[currentIndex].setAttribute('aria-current', 'false');

        currentIndex = (index + slides.length) % slides.length;

        slides[currentIndex].classList.remove('hidden');

        indicators[currentIndex].classList.remove(
            'w-2', 'bg-gray-400'
        );

        indicators[currentIndex].classList.add(
            'w-7', 'bg-[#24583B]'
        );

        indicators[currentIndex].setAttribute('aria-current', 'true');
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    function prevSlide() {
        showSlide(currentIndex - 1);
    }

    function startAutoSlide() {
        clearInterval(autoSlide);

        autoSlide = setInterval(nextSlide, 5000);
    }

    nextButton.addEventListener('click', function () {
        nextSlide();
        startAutoSlide();
    });

    prevButton.addEventListener('click', function () {
        prevSlide();
        startAutoSlide();
    });

    indicators.forEach(function (indicator) {

        indicator.addEventListener('click', function () {

            const index = Number(this.dataset.slideTo);

            showSlide(index);

            startAutoSlide();

        });

    });

    startAutoSlide();

});
</script>

@endif
