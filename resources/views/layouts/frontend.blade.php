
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

    @stack('styles')
</head>

<body class="bg-white text-gray-800 antialiased">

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

    @stack('scripts')

</body>


</body>
</html>
