
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sri Devi Herbals | Natural Herbal Products')</title>

    <meta name="description"
          content="@yield('meta_description', 'Discover natural herbal products at Sri Devi Herbals. Explore quality herbal hair care, skincare and wellness products.')">

    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:title" content="@yield('title', 'Sri Devi Herbals')">
    <meta property="og:description" content="@yield('meta_description', 'Natural herbal products for everyday wellness.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])




<style>
    /* =================================
       SRI DEVI HERBALS LOADER
    ================================= */

    #page-loader {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #f3f8f1, #fffaf0, #f8f1e9);
        opacity: 1;
        visibility: visible;
        transform: scale(1);
        transition: opacity .8s ease, transform .8s ease, visibility .8s;
    }

    #page-loader.loader-hidden {
        opacity: 0;
        visibility: hidden;
        transform: scale(.9);
        pointer-events: none;
    }

    .loader-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 440px;
        padding: 24px;
        text-align: center;
    }

    /* Logo */

    .loader-logo {
        width: 128px;
        height: 128px;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255,255,255,.8);
        backdrop-filter: blur(10px);
        box-shadow: 0 12px 35px rgba(47, 92, 55, .15);
        animation: logo-entrance 1.2s cubic-bezier(.34,1.56,.64,1) both,
                   logo-float 2s ease-in-out 1.2s infinite;
    }

    .loader-logo img {
        width: 96px;
        height: 96px;
        object-fit: cover;
        border-radius: 50%;
    }

    @keyframes logo-entrance {
        from {
            transform: scale(0) rotate(-180deg);
            opacity: 0;
        }
        to {
            transform: scale(1) rotate(0);
            opacity: 1;
        }
    }

    @keyframes logo-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .loader-title {
        font-family: Georgia, serif;
        font-size: 26px;
        font-weight: 700;
        color: #315b3e;
        margin-bottom: 6px;
    }

    .loader-tagline {
        color: #66856b;
        font-size: 14px;
    }

    /* Floating decorations */

    .loader-decorations {
        position: absolute;
        inset: 0;
        opacity: .2;
        pointer-events: none;
    }

    .floating-element {
        position: absolute;
        animation: floating 3s ease-in-out infinite;
    }

    .floating-element:nth-child(2) { animation-delay: .3s; }
    .floating-element:nth-child(3) { animation-delay: .6s; }
    .floating-element:nth-child(4) { animation-delay: .9s; }
    .floating-element:nth-child(5) { animation-delay: .4s; }
    .floating-element:nth-child(6) { animation-delay: .8s; }

    @keyframes floating {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(8deg); }
    }

    .decoration-leaf {
        color: #739a70;
        width: 55px;
        height: 55px;
    }

    .decoration-sparkle {
        color: #b28a53;
        width: 42px;
        height: 42px;
    }

    .organic-shape {
        width: 95px;
        height: 95px;
        border-radius: 40% 60% 60% 40%;
        background: #a9c7a0;
    }

    .organic-shape-alt {
        width: 80px;
        height: 80px;
        border-radius: 60% 40% 40% 60%;
        background: #d9bd94;
    }

    /* Herbal items */

    .herbal-items {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 38px auto 30px;
        min-height: 80px;
    }

    .herbal-item {
        flex: 1;
        min-width: 0;
        opacity: .3;
        transform: scale(.75);
        transition: all .5s ease;
    }

    .herbal-item.active,
    .herbal-item.completed {
        opacity: 1;
        transform: scale(1);
    }

    .herbal-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255,255,255,.65);
        box-shadow: 0 5px 15px rgba(47,92,55,.10);
    }

    .herbal-item.active .herbal-icon {
        animation: icon-pulse 1s ease-in-out infinite;
    }

    .herbal-icon svg {
        width: 25px;
        height: 25px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .herbal-item:nth-child(1) { color: #739a70; }
    .herbal-item:nth-child(2) { color: #b28a53; }
    .herbal-item:nth-child(3) { color: #668e69; }
    .herbal-item:nth-child(4) { color: #a77d4d; }
    .herbal-item:nth-child(5) { color: #527c55; }

    .herbal-item-name {
        color: #55765b;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    @keyframes icon-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }

    /* Progress */

    .loader-progress {
        width: 100%;
        max-width: 280px;
        height: 8px;
        margin: 0 auto 22px;
        overflow: hidden;
        border-radius: 20px;
        background: rgba(143,174,135,.25);
        box-shadow: inset 0 1px 3px rgba(0,0,0,.08);
    }

    #loader-progress-bar {
        width: 20%;
        height: 100%;
        border-radius: 20px;
        background: linear-gradient(90deg, #739a70, #b28a53);
        box-shadow: 0 0 10px rgba(115,154,112,.3);
        transition: width .5s ease;
    }

    .loader-message {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 24px;
        color: #55765b;
        font-size: 14px;
        font-weight: 600;
    }

    .loader-message svg {
        width: 17px;
        height: 17px;
    }

    .loader-subtitle {
        margin-top: 9px;
        color: #66856b;
        font-size: 12px;
        opacity: .8;
    }

    @media (max-width: 400px) {
        .herbal-items { gap: 7px; }
        .herbal-item-name { font-size: 9px; }
        .herbal-icon { width: 42px; height: 42px; }
        .loader-title { font-size: 23px; }
    }
</style>



    @stack('styles')
</head>

<body class="bg-white text-gray-800 antialiased">


   <div id="page-loader">

        {{-- Floating Decorations --}}
        <div class="loader-decorations">

            <svg class="floating-element decoration-leaf"
                 style="top:20%;left:12%"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                <path d="M4 21c4-7 8-10 13-13"/>
            </svg>

            <svg class="floating-element decoration-sparkle"
                 style="top:30%;right:12%"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/>
                <path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/>
            </svg>

            <svg class="floating-element decoration-leaf"
                 style="bottom:22%;left:13%"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                <path d="M4 21c4-7 8-10 13-13"/>
            </svg>

            <svg class="floating-element decoration-sparkle"
                 style="bottom:18%;right:13%"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/>
            </svg>

            <div class="floating-element organic-shape"
                 style="top:25%;left:32%"></div>

            <div class="floating-element organic-shape-alt"
                 style="bottom:28%;right:25%"></div>

        </div>

        <div class="loader-content">

            {{-- Logo --}}
            <div class="loader-logo">
                <img src="{{ asset('logo.webp') }}"
                     alt="Sridevi Herbal & Co">
            </div>

            <h1 class="loader-title">
                Sridevi Herbal & Co
            </h1>

            <p class="loader-tagline">
                Purely Natural Care
            </p>

            {{-- Herbal Items --}}
            <div class="herbal-items" id="herbal-items">

                <div class="herbal-item active">
                    <div class="herbal-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                            <path d="M4 21c4-7 8-10 13-13"/>
                        </svg>
                    </div>
                    <div class="herbal-item-name">Natural Herbs</div>
                </div>

                <div class="herbal-item">
                    <div class="herbal-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/>
                            <path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/>
                        </svg>
                    </div>
                    <div class="herbal-item-name">Pure Essence</div>
                </div>

                <div class="herbal-item">
                    <div class="herbal-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>
                    </div>
                    <div class="herbal-item-name">Wellness Care</div>
                </div>

                <div class="herbal-item">
                    <div class="herbal-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                        </svg>
                    </div>
                    <div class="herbal-item-name">Ayurvedic Power</div>
                </div>

                <div class="herbal-item">
                    <div class="herbal-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 4C12 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                            <path d="M4 21c4-7 8-10 13-13"/>
                        </svg>
                    </div>
                    <div class="herbal-item-name">Herbal Magic</div>
                </div>

            </div>

            {{-- Progress Bar --}}
            <div class="loader-progress">
                <div id="loader-progress-bar"></div>
            </div>

            {{-- Loading Message --}}
            <div class="loader-message" id="loader-message">
                <span>🌿</span>
                <span>Preparing herbal goodness...</span>
            </div>

            <p class="loader-subtitle">
                Trusted by crores • 100% Natural • Chemical-Free
            </p>

        </div>
    </div>

    @include('components.frontend.header')

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#173D2B] text-white mt-16">
        <div class="max-w-7xl mx-auto px-5 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">

            <div>
                <h2 class="text-2xl font-bold text-[#D6B879]">
                    Sri Devi Herbals
                </h2>
                <p class="text-gray-300 mt-4 leading-7">
                    Discover nature-inspired herbal products
                    for your everyday care and wellness.
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Quick Links</h3>
                <ul class="space-y-3 text-gray-300">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Shop</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Customer Care</h3>
                <ul class="space-y-3 text-gray-300">
                    <li><a href="#">My Account</a></li>
                    <li><a href="#">My Orders</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Return Policy</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-4">Contact</h3>
                <p class="text-gray-300">Email: support@example.com</p>
                <p class="text-gray-300 mt-3">Phone: +91 XXXXX XXXXX</p>
            </div>
        </div>

        <div class="border-t border-white/20 text-center py-5 text-sm text-gray-300">
            © {{ date('Y') }} Sri Devi Herbals. All rights reserved.
        </div>
    </footer>




    {{-- Shared Image Cropper Modal --}}
    <div id="sharedImageCropModal"
         class="fixed inset-0 z-[200] bg-black/70 hidden items-center justify-center p-4">

        <div class="bg-white rounded-xl w-full max-w-2xl overflow-hidden">

            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Image Editor</h3>

                <button type="button" id="imageCropClose"
                        class="text-2xl text-gray-500">&times;</button>
            </div>

            <div class="p-4">
                <div class="max-h-[400px] overflow-hidden bg-gray-100">
                    <img id="sharedCropImage" class="block max-w-full">
                </div>

                <div class="flex flex-wrap gap-2 mt-4">
                    <button type="button" id="rotateLeft"
                            class="px-3 py-2 bg-gray-100 rounded-lg text-sm">
                        ↶ Rotate Left
                    </button>

                    <button type="button" id="rotateRight"
                            class="px-3 py-2 bg-gray-100 rounded-lg text-sm">
                        ↷ Rotate Right
                    </button>

                    <button type="button" id="zoomIn"
                            class="px-3 py-2 bg-gray-100 rounded-lg text-sm">
                        + Zoom
                    </button>

                    <button type="button" id="zoomOut"
                            class="px-3 py-2 bg-gray-100 rounded-lg text-sm">
                        − Zoom
                    </button>

                    <button type="button" id="resetCrop"
                            class="px-3 py-2 bg-gray-100 rounded-lg text-sm">
                        Reset
                    </button>
                </div>
            </div>

            <div class="p-4 border-t flex justify-end gap-2">
                <button type="button" id="cancelCrop"
                        class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

                <button type="button" id="saveCrop"
                        class="px-5 py-2 bg-green-700 text-white rounded-lg">
                    Crop & Convert WebP
                </button>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>




<script>
document.addEventListener('DOMContentLoaded', function () {

    const loader = document.getElementById('page-loader');
    const items = document.querySelectorAll('.herbal-item');
    const progressBar = document.getElementById('loader-progress-bar');
    const message = document.getElementById('loader-message');

    if (!loader || !items.length || !progressBar || !message) {
        return;
    }

    let currentItem = 0;
    let animationFinished = false;
    let pageLoaded = document.readyState === 'complete';
    let loaderHidden = false;

    const totalItems = items.length;

    function updateLoader() {

        items.forEach((item, index) => {
            item.classList.remove('active', 'completed');

            if (index < currentItem) {
                item.classList.add('completed');
            } else if (index === currentItem) {
                item.classList.add('active');
            }
        });

        progressBar.style.width =
            ((currentItem + 1) / totalItems * 100) + '%';

        if (currentItem === totalItems - 1) {
            message.innerHTML =
                '<span>✨</span><span>Welcome to Natural Wellness</span><span>✨</span>';
        } else {
            message.innerHTML =
                '<span>🌿</span><span>Preparing herbal goodness...</span>';
        }
    }

    function hideLoader() {

        if (loaderHidden || !animationFinished || !pageLoaded) {
            return;
        }

        loaderHidden = true;
        loader.classList.add('loader-hidden');
    }

    updateLoader();

    const interval = setInterval(function () {

        if (currentItem < totalItems - 1) {

            currentItem++;
            updateLoader();

        } else {

            clearInterval(interval);

            animationFinished = true;

            // Match the original GSAP exit duration
            setTimeout(hideLoader, 800);
        }

    }, 800);

    window.addEventListener('load', function () {
        pageLoaded = true;
        hideLoader();
    });

    // Handle browser back/forward cache
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            loader.classList.add('loader-hidden');
            loaderHidden = true;
        }
    });

});
</script>


    @stack('scripts')

</body>



</html>
