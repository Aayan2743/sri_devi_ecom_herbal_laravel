
<header class="bg-white sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-5">
        <div class="h-20 flex items-center justify-between">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-11 h-11 rounded-full bg-[#24583B] text-white flex items-center justify-center text-2xl">
                    🌿
                </div>
                <div>
                    <h1 class="text-xl font-bold text-[#24583B]">Sri Devi Herbals</h1>
                    <p class="text-[10px] tracking-[3px] text-gray-500">NATURE & WELLNESS</p>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">

                <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>

                <!-- Desktop Categories Dropdown -->
                <div class="relative group">
                    <button type="button"
                        class="flex items-center gap-1 hover:text-green-700 py-4">
                        Categories
                        <svg class="w-4 h-4 transition-transform group-hover:rotate-180"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="absolute left-0 top-full w-60 bg-white shadow-xl rounded-lg border border-gray-100
                        opacity-0 invisible group-hover:opacity-100 group-hover:visible
                        transition-all duration-200 py-2">

                        @forelse($categories as $category)
                            <a href="{{ url('/category/' . $category->slug) }}"
                                class="block px-5 py-3 hover:bg-green-50 hover:text-green-700">
                                {{ $category->name }}
                            </a>
                        @empty
                            <p class="px-5 py-3 text-gray-500">
                                No categories available
                            </p>
                        @endforelse

                        <a href="{{ url('/categories') }}"
                            class="block px-5 py-3 font-semibold text-[#24583B] border-t hover:bg-green-50">
                            View All Categories →
                        </a>
                    </div>
                </div>

                <a href="{{ route('home') }}#products" class="hover:text-green-700">Shop</a>
                <a href="{{ route('our-story') }}" class="hover:text-green-700">About Us</a>
                <a href="{{ route('bath-powder.story') }}" class="hover:text-green-700">Bath Powder Story</a>
                <a href="{{ route('contact') }}" class="hover:text-green-700">Contact</a>
            </nav>

            <!-- Actions -->
           
<!-- Actions -->
<div class="flex items-center gap-3 sm:gap-5">

    {{-- Customer Profile / Login --}}
    @if(Auth::guard('customer')->check())

        @php
            $customer = Auth::guard('customer')->user();
            $profileImage = $customer->profile_image;
        @endphp

        <div class="relative group">

            <a href="{{ route('customer.profile') }}"
               aria-label="My Account"
               title="My Account"
               class="w-10 h-10 flex items-center justify-center rounded-full
                      bg-[#24583B] text-white hover:bg-[#23452F]
                      transition overflow-hidden">

                @if($profileImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($profileImage))
                    <img src="{{ asset('storage/' . $profileImage) }}"
                         alt="{{ $customer->name }}"
                         class="w-full h-full object-cover">
                @else
                    <span class="text-lg font-bold">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </span>
                @endif

            </a>

            <div class="absolute right-0 top-full hidden group-hover:block
                        bg-white shadow-lg rounded-lg w-48 z-50 border">

                <a href="{{ route('customer.profile') }}"
                   class="block px-4 py-3 hover:bg-gray-100">
                    My Account
                </a>

                <form action="{{ route('customer.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-3 text-red-600 hover:bg-gray-100">
                        Logout
                    </button>
                </form>

            </div>
        </div>

    @else

        <a href="{{ route('customer.login') }}"
           aria-label="Login"
           title="Login / Register"
           class="w-10 h-10 flex items-center justify-center rounded-full
                  border border-[#24583B] text-[#24583B]
                  hover:bg-[#24583B] hover:text-white transition">

            <svg class="w-6 h-6" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round"
                 stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
            </svg>

        </a>

    @endif

    {{-- Shopping Cart --}}
    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <a href="{{ route('cart.index') }}"
       aria-label="Shopping Cart"
       title="Shopping Cart"
       class="relative w-10 h-10 flex items-center justify-center
              rounded-full bg-green-50 border border-green-100
              text-[#24583B] hover:bg-[#24583B] hover:text-white
              transition duration-200">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.96-1.61L23 6H6"/>
        </svg>

       <span data-cart-count
      class="absolute -top-1.5 -right-1.5
             min-w-[19px] h-[19px] px-1
             bg-red-600 text-white text-[10px]
             font-bold rounded-full
             items-center justify-center
             border-2 border-white
             {{ $cartCount > 0 ? 'flex' : 'hidden' }}">
    {{ $cartCount }}
</span>

    </a>

    {{-- Wishlist Icon --}}
@if(Auth::guard('customer')->check())

    @php
        $wishlistCount = Auth::guard('customer')->user()
            ->wishlist()
            ->withCount('items')
            ->first()
            ?->items_count ?? 0;
    @endphp

    <a href="{{ route('customer.wishlist.index') }}"
       aria-label="My Wishlist"
       title="My Wishlist"
       class="relative w-10 h-10 flex items-center justify-center
              rounded-full bg-red-50 border border-red-100
              text-red-600 hover:bg-red-600 hover:text-white
              transition duration-200">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-6 h-6"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

        </svg>

        @if($wishlistCount > 0)
            <span class="absolute -top-1.5 -right-1.5
                         min-w-[19px] h-[19px] px-1
                         bg-red-600 text-white text-[10px]
                         font-bold rounded-full
                         flex items-center justify-center
                         border-2 border-white">
                {{ $wishlistCount }}
            </span>
        @endif

    </a>

@endif

    {{-- Mobile Menu Button --}}
    <button id="menuToggle"
            type="button"
            aria-label="Open menu"
            aria-expanded="false"
            class="lg:hidden w-10 h-10 flex items-center
                   justify-center rounded-full
                   text-[#24583B] hover:bg-green-50 text-xl">
        ☰
    </button>

</div>





        </div>

        <!-- Mobile Navigation -->
        <nav id="mobileMenu" class="hidden lg:hidden border-t py-5 space-y-4 text-sm">

            <a class="block" href="{{ route('home') }}">Home</a>

            <!-- Mobile Categories Dropdown -->
            <div>
                <button id="mobileCategoryToggle" type="button"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between py-2">
                    Categories
                    <span id="mobileCategoryArrow">⌄</span>
                </button>

                <div id="mobileCategoryMenu" class="hidden pl-4 space-y-3 mt-3">

                    @forelse($categories as $category)
                        <a class="block"
                            href="{{ url('/category/' . $category->slug) }}">
                            {{ $category->name }}
                        </a>
                    @empty
                        <p class="text-gray-500">No categories available</p>
                    @endforelse

                    <a class="block font-semibold text-[#24583B]"
                        href="{{ url('/categories') }}">
                        View All Categories →
                    </a>
                </div>
            </div>

            <a class="block" href="{{ route('home') }}#products">Shop</a>
            <a class="block" href="{{ route('our-story') }}">About Us</a>
            <a class="block" href="{{ route('bath-powder.story') }}">Bath Powder Story</a>
            <a class="block" href="{{ route('contact') }}">Contact</a>

        </nav>
    </div>
</header>
