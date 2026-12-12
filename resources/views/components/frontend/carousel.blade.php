<section id="heroCarouselSection"
         class="relative w-full overflow-hidden bg-[#24583b]">

    @if(isset($banners) && $banners->isNotEmpty())
        <div id="heroCarousel" class="relative">
            @foreach($banners as $index => $banner)
                <div class="hero-slide relative min-h-[500px] sm:min-h-[600px] lg:min-h-[700px] {{ $index === 0 ? '' : 'hidden' }}"
     data-slide="{{ $index }}">

                    {{-- Responsive banner image --}}
                    <picture class="absolute inset-0 block h-full w-full">
                        @if($banner->mobile_image)
                            <source media="(max-width: 767px)" srcset="{{ asset('storage/' . $banner->mobile_image) }}">
                        @endif
                        <img src="{{ asset('storage/' . $banner->desktop_image) }}"
                             alt="{{ $banner->alt_text ?: $banner->title }}"
                             class="h-full w-full object-cover"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                             @if($index === 0) fetchpriority="high" @endif>
                    </picture>

                    {{-- Reference-style green overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-r from-[#268c43]/85 via-[#398f48]/65 to-[#24583b]/15"></div>

                    {{-- Soft decorative leaf details --}}
                    <div class="pointer-events-none absolute inset-0 overflow-hidden">
                        <svg class="absolute left-[6%] top-[15%] h-10 w-10 text-white/25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/><path d="M4 21c4-7 8-10 13-13"/>
                        </svg>
                        <svg class="absolute bottom-[18%] left-[7%] h-11 w-11 text-white/35" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>
                    </div>

                    {{-- Banner text --}}
                    <div class="relative z-10 flex h-full min-h-[500px] items-center justify-center px-6 py-14 text-center sm:min-h-[600px] lg:min-h-[700px]">
                        <div class="mx-auto max-w-5xl">
                            @if($banner->subtitle)
                                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/20 px-5 py-2.5 text-sm font-semibold text-white shadow-sm backdrop-blur-md">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/><path d="M4 21c4-7 8-10 13-13"/>
                                    </svg>
                                    {{ $banner->subtitle }}
                                </div>
                            @endif

                            <h1 class="text-4xl font-bold leading-[1.08] tracking-tight text-white drop-shadow-lg sm:text-5xl md:text-6xl lg:text-[76px]"
                                style="font-family:Georgia,serif;">
                                {{ $banner->title }}
                            </h1>

                            @if($banner->description)
                                <p class="mx-auto mt-5 max-w-3xl text-base font-medium leading-relaxed text-white drop-shadow-md sm:text-xl md:text-2xl">
                                    {{ $banner->description }}
                                </p>
                            @endif

                            @if($banner->button_text && $banner->button_url)
                                <a href="{{ $banner->button_url }}"
                                   target="{{ $banner->target ?: '_self' }}"
                                   @if($banner->target === '_blank') rel="noopener noreferrer" @endif
                                   class="mt-10 inline-flex items-center gap-3 rounded-full border border-white/10 bg-[#861f20] px-9 py-4 text-base font-bold text-white shadow-lg transition hover:-translate-y-1 hover:bg-[#701719]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/>
                                    </svg>
                                    {{ $banner->button_text }}
                                    <span class="text-2xl leading-none">›</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if($banners->count() > 1)
                <button type="button" id="prevSlide" aria-label="Previous banner"
                        class="absolute left-5 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/25 text-3xl text-white backdrop-blur-sm transition hover:bg-white/45 md:left-9 md:h-14 md:w-14">
                    ‹
                </button>
                <button type="button" id="nextSlide" aria-label="Next banner"
                        class="absolute right-5 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/25 text-3xl text-white backdrop-blur-sm transition hover:bg-white/45 md:right-9 md:h-14 md:w-14">
                    ›
                </button>

                <div id="slideIndicators" class="absolute bottom-6 left-1/2 z-20 flex -translate-x-1/2 items-center gap-3">
                    @foreach($banners as $index => $banner)
                        <button type="button"
                                data-slide-to="{{ $index }}"
                                aria-label="Go to banner {{ $index + 1 }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                class="h-3 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-white' : 'w-3 bg-white/50 hover:bg-white/80' }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="relative flex min-h-[500px] items-center justify-center px-6 py-14 text-center sm:min-h-[600px] lg:min-h-[700px]">
            <div class="absolute inset-0 bg-gradient-to-r from-[#268c43] via-[#398f48] to-[#24583b]"></div>
            <div class="relative z-10 max-w-4xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/20 px-5 py-2 text-sm font-semibold text-white">🌿 100% Natural &amp; Pure</span>
                <h1 class="mt-6 text-4xl font-bold leading-tight text-white sm:text-5xl md:text-7xl" style="font-family:Georgia,serif;">Pure Herbal Living</h1>
                <p class="mt-5 text-lg text-white sm:text-2xl">Discover the goodness of nature for everyday wellness.</p>
                <a href="#products" class="mt-9 inline-flex rounded-full bg-[#861f20] px-9 py-4 font-bold text-white hover:bg-[#701719]">Shop Now →</a>
            </div>
        </div>
    @endif
</section>


<style>
    #heroCarouselSection,
    #heroCarouselSection #heroCarousel,
    #heroCarouselSection .hero-slide {
        min-height: 600px !important;
        height: 600px !important;
    }

    #heroCarouselSection .hero-slide > .relative.z-10 {
        min-height: 600px !important;
        height: 600px !important;
    }

    @media (max-width: 767px) {
        #heroCarouselSection,
        #heroCarouselSection #heroCarousel,
        #heroCarouselSection .hero-slide,
        #heroCarouselSection .hero-slide > .relative.z-10 {
            min-height: 500px !important;
            height: 500px !important;
        }
    }
</style>

@if(isset($banners) && $banners->count() > 1)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('heroCarousel');
    if (!carousel) return;

    const slides = Array.from(carousel.querySelectorAll('.hero-slide'));
    const indicators = Array.from(carousel.querySelectorAll('[data-slide-to]'));
    const previous = document.getElementById('prevSlide');
    const next = document.getElementById('nextSlide');

    if (slides.length < 2 || !previous || !next) return;

    let currentIndex = 0;
    let autoSlide;

    function showSlide(index) {
        slides[currentIndex].classList.add('hidden');
        indicators[currentIndex]?.classList.remove('w-7', 'bg-white');
        indicators[currentIndex]?.classList.add('w-3', 'bg-white/50');
        indicators[currentIndex]?.setAttribute('aria-current', 'false');

        currentIndex = (index + slides.length) % slides.length;

        slides[currentIndex].classList.remove('hidden');
        indicators[currentIndex]?.classList.remove('w-3', 'bg-white/50');
        indicators[currentIndex]?.classList.add('w-7', 'bg-white');
        indicators[currentIndex]?.setAttribute('aria-current', 'true');
    }

    function restartAutoSlide() {
        window.clearInterval(autoSlide);
        autoSlide = window.setInterval(() => showSlide(currentIndex + 1), 5000);
    }

    next.addEventListener('click', () => {
        showSlide(currentIndex + 1);
        restartAutoSlide();
    });

    previous.addEventListener('click', () => {
        showSlide(currentIndex - 1);
        restartAutoSlide();
    });

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', function () {
            showSlide(Number(this.dataset.slideTo));
            restartAutoSlide();
        });
    });

    restartAutoSlide();
});
</script>
@endif
