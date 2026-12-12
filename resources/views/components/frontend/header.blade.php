
@php
    $cartCount = collect(session('cart', []))->sum('quantity');

    $customer = Auth::guard('customer')->user();

    $wishlistCount = 0;

    if ($customer) {
        $wishlistCount = $customer->wishlist()
            ->withCount('items')
            ->first()
            ?->items_count ?? 0;
    }

    // Get all active parent categories.
    $headerCategories = \Illuminate\Support\Facades\Cache::remember(
        'sri_header_categories_v2',
        now()->addMinutes(10),
        function () {
            return \App\Models\Category::query()
                ->select('id', 'name', 'slug', 'sort_order')
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        }
    );

    $visibleCategories = $headerCategories->take(8);
    $moreCategories = $headerCategories->skip(8);
@endphp


<style>
    /* =========================================================
       SRI DEVI HERBALS - COMPLETE RESPONSIVE HEADER
       Desktop: one horizontal row
       Mobile: brand/actions row + search row
    ========================================================= */

    .sri-announcement {
        background: linear-gradient(105deg, #328b43 0%, #58a447 48%, #b47a22 100%);
        color: #fff;
    }

    .sri-announcement-inner {
        min-height: 76px;
        padding: 10px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .sri-announcement-title {
        margin: 0;
        font-family: Georgia, serif;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.35;
    }

    .sri-announcement-subtitle {
        margin: 4px 0 0;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
    }

    .sri-main-header {
        width: 100%;
        min-height: 104px;
        display: grid;
        grid-template-columns: minmax(250px, 310px) minmax(280px, 1fr) auto;
        align-items: center;
        gap: 28px;
        padding: 14px 28px;
    }

    .sri-brand {
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        color: #315f3a;
        text-decoration: none;
    }

    .sri-brand img {
        display: block;
        width: 58px;
        height: 58px;
        min-width: 58px;
        max-width: 58px;
        flex: 0 0 58px;
        object-fit: contain;
    }

    .sri-brand-text {
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .sri-brand-name {
        display: block;
        color: #315f3a;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .sri-brand-tagline {
        display: block;
        margin-top: 4px;
        color: #63836a;
        font-size: 13px;
        line-height: 1.3;
        letter-spacing: .2px;
    }

    .sri-search {
        width: 100%;
        max-width: 760px;
        min-width: 0;
        height: 54px;
        margin: 0 auto;
        padding: 4px;
        display: flex;
        align-items: center;
        border: 1.5px solid #d8e8d8;
        border-radius: 999px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(36, 88, 59, .04);
    }

    .sri-search:focus-within {
        border-color: #79ad7d;
        box-shadow: 0 0 0 3px rgba(88, 164, 71, .10);
    }

    .sri-search input {
        width: 100%;
        min-width: 0;
        height: 100%;
        padding: 0 18px;
        border: 0;
        outline: 0;
        background: transparent;
        color: #315f3a;
        text-align: center;
        font-size: 15px;
        box-shadow: none;
    }

    .sri-search input::placeholder {
        color: #78a77b;
        opacity: 1;
    }

    .sri-search input:focus {
        border: 0;
        outline: 0;
        box-shadow: none;
    }

    .sri-search button {
        width: 44px;
        height: 44px;
        min-width: 44px;
        flex: 0 0 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: #24583b;
        color: #fff;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .sri-search button:hover {
        background: #173d2b;
        transform: scale(1.03);
    }

    .sri-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        white-space: nowrap;
    }

    .sri-action-link {
        position: relative;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #347b42;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }

    .sri-action-link:hover {
        background: #edf7ed;
        color: #24583b;
    }

    .sri-action-link svg {
        width: 25px;
        height: 25px;
    }

    .sri-account-wrap {
        position: relative;
    }

    .sri-account-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 100;
        width: 190px;
        padding: 8px;
        border: 1px solid #e5eee2;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(25, 65, 35, .14);
        opacity: 0;
        visibility: hidden;
        transform: translateY(6px);
        transition: all .18s ease;
    }

    .sri-account-wrap:hover .sri-account-dropdown,
    .sri-account-wrap:focus-within .sri-account-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .sri-account-dropdown a,
    .sri-account-dropdown button {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #425d46;
        text-align: left;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
    }

    .sri-account-dropdown a:hover {
        background: #f0f7ed;
    }

    .sri-account-dropdown button {
        color: #c24141;
    }

    .sri-account-dropdown button:hover {
        background: #fff1f1;
    }

    .sri-count {
        position: absolute;
        top: -2px;
        right: -2px;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 999px;
        background: #70ad72;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        line-height: 1;
    }

    .sri-menu-toggle {
        display: none;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #347b42;
        cursor: pointer;
    }

    .sri-menu-toggle:hover {
        background: #edf7ed;
    }

    /* Desktop category navigation */
    .sri-desktop-nav {
        display: block;
        border-top: 1px solid #e8efe5;
        border-bottom: 1px solid #e2ebdf;
        background: #f7faf5;
    }

    .sri-desktop-nav-inner {
        max-width: 1600px;
        min-height: 58px;
        margin: 0 auto;
        padding: 7px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .sri-nav-categories {
        display: flex;
        flex: 1 1 auto;
        min-width: 0;
        align-items: center;
        gap: 3px;
        overflow: visible;
    }

    .sri-nav-stories {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 3px;
    }

    .sri-nav-link,
    .sri-nav-story {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 11px;
        border-radius: 8px;
        color: #416f46;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex: 0 1 auto;
        transition: background .2s ease, color .2s ease;
    }

    .sri-nav-link:hover,
    .sri-nav-story:hover {
        background: #e7f2e4;
        color: #24583b;
    }

    .sri-nav-stories {
        padding-left: 12px;
        border-left: 1px solid #dce8d9;
        gap: 5px;
    }

    .sri-nav-story {
        font-size: 12px;
        font-weight: 700;
    }

    .sri-nav-more {
        position: relative;
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        margin-left: 4px;
    }

    .sri-nav-more-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 12px;
        border: 1px solid #d7e7d3;
        border-radius: 8px;
        background: #edf6e9;
        color: #32683b;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .sri-nav-dropdown {
        position: absolute;
        top: calc(100% + 7px);
        left: 0;
        z-index: 110;
        width: 220px;
        max-height: 320px;
        overflow-y: auto;
        padding: 8px;
        border: 1px solid #e3ecdf;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(30, 70, 40, .13);
        opacity: 0;
        visibility: hidden;
        transform: translateY(6px);
        transition: all .18s ease;
    }

    .sri-nav-more:hover .sri-nav-dropdown,
    .sri-nav-more:focus-within .sri-nav-dropdown,
    .sri-nav-more.is-open .sri-nav-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .sri-nav-dropdown a {
        display: block;
        padding: 10px 12px;
        border-radius: 8px;
        color: #416f46;
        font-size: 13px;
        text-decoration: none;
    }

    .sri-nav-dropdown a:hover {
        background: #eff7ec;
        color: #24583b;
    }

    /* Mobile navigation */
    .sri-mobile-nav {
        display: none;
        padding: 8px 18px 16px;
        border-top: 1px solid #e8efe5;
        border-bottom: 1px solid #e2ebdf;
        background: #fff;
        box-shadow: 0 10px 20px rgba(30, 70, 40, .08);
    }

    .sri-mobile-nav.is-open {
        display: block;
    }

    .sri-mobile-link,
    .sri-mobile-category-toggle {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        padding: 13px 4px;
        border: 0;
        border-bottom: 1px solid #edf1eb;
        background: transparent;
        color: #3f7545;
        text-align: left;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .sri-mobile-category-list {
        padding: 4px 0 9px 14px;
        border-bottom: 1px solid #edf1eb;
    }

    .sri-mobile-category-list a {
        display: block;
        padding: 9px 6px;
        color: #627765;
        font-size: 13px;
        text-decoration: none;
    }

    .sri-mobile-category-list a:hover {
        color: #24583b;
        background: #f4f8f1;
    }

    .sri-mobile-account {
        display: block;
        margin-top: 12px;
        padding: 12px 14px;
        border-radius: 9px;
        background: #edf7ed;
        color: #24583b;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    /* Tablet and smaller desktop */
    @media (max-width: 1100px) and (min-width: 901px) {
        .sri-main-header {
            grid-template-columns: minmax(220px, 260px) minmax(220px, 1fr) auto;
            gap: 16px;
            padding-right: 18px;
            padding-left: 18px;
        }

        .sri-brand-name {
            font-size: 20px;
        }

        .sri-brand img {
            width: 52px;
            height: 52px;
            min-width: 52px;
            max-width: 52px;
            flex-basis: 52px;
        }

        .sri-header-actions {
            gap: 5px;
        }

        .sri-nav-link {
            padding-right: 7px;
            padding-left: 7px;
            font-size: 12px;
        }

        .sri-nav-story {
            padding-right: 7px;
            padding-left: 7px;
            font-size: 11px;
        }
    }

    /* Mobile / tablet header */
    @media (max-width: 900px) {
        .sri-announcement-inner {
            min-height: 72px;
            padding: 8px 12px;
        }

        .sri-announcement-title {
            max-width: 100%;
            font-size: 15px;
            line-height: 1.3;
        }

        .sri-announcement-subtitle {
            font-size: 11px;
            line-height: 1.35;
        }

        .sri-main-header {
            min-height: auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "brand actions"
                "search search";
            align-items: center;
            gap: 12px 8px;
            padding: 12px 14px;
        }

        .sri-brand {
            grid-area: brand;
            min-width: 0;
            gap: 9px;
            overflow: hidden;
        }

        .sri-brand img {
            width: 46px;
            height: 46px;
            min-width: 46px;
            max-width: 46px;
            flex-basis: 46px;
        }

        .sri-brand-name {
            overflow: hidden;
            font-size: 17px;
            line-height: 1.2;
            text-overflow: ellipsis;
        }

        .sri-brand-tagline {
            margin-top: 3px;
            font-size: 11px;
        }

        .sri-header-actions {
            grid-area: actions;
            gap: 3px;
        }

        .sri-action-link,
        .sri-menu-toggle {
            width: 36px;
            height: 38px;
            flex-basis: 36px;
        }

        .sri-action-link svg {
            width: 22px;
            height: 22px;
        }

        .sri-menu-toggle {
            display: inline-flex;
        }

        .sri-search {
            grid-area: search;
            width: 100%;
            max-width: none;
            height: 44px;
            margin: 0;
        }

        .sri-search input {
            padding: 0 10px;
            font-size: 14px;
        }

        .sri-search button {
            width: 36px;
            height: 36px;
            min-width: 36px;
            flex-basis: 36px;
        }

        .sri-desktop-nav {
            display: none;
        }

        .sri-mobile-nav {
            display: none;
        }

        .sri-mobile-nav.is-open {
            display: block;
        }
    }

    @media (max-width: 380px) {
        .sri-brand img {
            width: 40px;
            height: 40px;
            min-width: 40px;
            max-width: 40px;
            flex-basis: 40px;
        }

        .sri-brand-name {
            font-size: 15px;
        }

        .sri-header-actions {
            gap: 1px;
        }

        .sri-action-link,
        .sri-menu-toggle {
            width: 33px;
            height: 36px;
            flex-basis: 33px;
        }

        .sri-announcement-title {
            font-size: 13px;
        }
    }
</style>

<header class="sticky top-0 z-50 bg-white shadow-sm">

    {{-- 1. Announcement bar --}}
    <div class="sri-announcement relative overflow-hidden">
        <div class="sri-announcement-inner mx-auto max-w-[1600px]">
            <p class="sri-announcement-title">
                🌿 Welcome to Sridevi Herbal &amp; Co – Purely Natural Care 🌿
            </p>
            <p class="sri-announcement-subtitle">
                Trusted by crores <span class="px-1">•</span> Free delivery <span class="px-1">•</span> Cash on delivery
            </p>
        </div>
        <span class="pointer-events-none absolute left-[3%] top-2 text-white/20">♧</span>
        <span class="pointer-events-none absolute right-[4%] top-3 text-white/20">♧</span>
    </div>

    {{-- 2. Main header --}}
    <div class="border-b border-[#e7ece5] bg-[#fffefa]">
        <div class="mx-auto max-w-[1600px] px-0 sm:px-2 xl:px-4">
            <div class="sri-main-header">

                {{-- Brand --}}
                <a href="{{ route('home') }}" class="sri-brand">
                    <img
                        src="{{ asset('logo.webp') }}"
                        alt="Sridevi Herbal & Co"
                        width="58"
                        height="58"
                    >
                    <span class="sri-brand-text">
                        <span class="sri-brand-name">Sridevi Herbal &amp; Co</span>
                        <span class="sri-brand-tagline">Pure Herbal Living</span>
                    </span>
                </a>

                {{-- Search --}}
                <form action="{{ route('home') }}" method="GET" class="sri-search">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search for natural products..."
                        aria-label="Search products"
                    >
                    <button type="submit" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="21" height="21">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 4 4" stroke-linecap="round"></path>
                        </svg>
                    </button>
                </form>

                {{-- Right actions --}}
                <div class="sri-header-actions">

                    <a href="{{ route('our-story') }}"
                       class="hidden whitespace-nowrap text-sm font-semibold text-[#43834b] transition hover:text-[#24583b] xl:inline">
                        About Us
                    </a>

                    {{-- Customer account --}}
                    @if($customer)
                        <div class="sri-account-wrap">
                            <a href="{{ route('customer.profile') }}"
                               aria-label="My account"
                               class="sri-action-link overflow-hidden">
                                @if($customer->profile_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($customer->profile_image))
                                    <img src="{{ asset('storage/' . $customer->profile_image) }}"
                                         alt="{{ $customer->name }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke-linecap="round"></path>
                                    </svg>
                                @endif
                            </a>
                            <div class="sri-account-dropdown">
                                <a href="{{ route('customer.profile') }}">My Account</a>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('customer.login') }}"
                           aria-label="Login / Register"
                           class="sri-action-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke-linecap="round"></path>
                            </svg>
                        </a>
                    @endif

                    {{-- Wishlist --}}
                    @if($customer)
                        <a href="{{ route('customer.wishlist.index') }}"
                           aria-label="Wishlist"
                           class="sri-action-link hidden sm:inline-flex">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z" stroke-linejoin="round"></path>
                            </svg>
                            @if($wishlistCount > 0)
                                <span data-wishlist-count class="sri-count">{{ $wishlistCount }}</span>
                            @endif
                        </a>
                    @endif

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}"
                       aria-label="Shopping cart"
                       class="sri-action-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"></path>
                            <circle cx="10" cy="20" r="1"></circle>
                            <circle cx="18" cy="20" r="1"></circle>
                        </svg>
                        <span data-cart-count class="sri-count {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                    </a>

                    {{-- Mobile menu button --}}
                    <button id="menuToggle"
                            type="button"
                            class="sri-menu-toggle"
                            aria-label="Open menu"
                            aria-expanded="false"
                            aria-controls="mobileMenu">
                        <svg class="menu-open-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Desktop category navigation --}}

<nav class="sri-desktop-nav" aria-label="Main navigation">
    <div class="sri-desktop-nav-inner">

        <div class="sri-nav-categories">

            {{-- First 8 categories --}}
            @foreach($visibleCategories as $category)
                <a href="{{ url('/category/' . $category->slug) }}"
                   class="sri-nav-link">
                    {{ $category->name }}
                </a>
            @endforeach

            {{-- Remaining categories --}}
            @if($moreCategories->isNotEmpty())
                <div class="sri-nav-more" id="desktopMoreMenu">

                    <button type="button" class="sri-nav-more-button" id="desktopMoreToggle" aria-expanded="false" aria-controls="desktopMoreDropdown">
                        More
                        <svg width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <div class="sri-nav-dropdown" id="desktopMoreDropdown">
                        @foreach($moreCategories as $category)
                            <a href="{{ url('/category/' . $category->slug) }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                </div>
            @endif

        </div>

        <div class="sri-nav-stories">
            <a href="{{ route('bath-powder.story') }}" class="sri-nav-story">
                Bath Powder Story
            </a>

            <a href="{{ route('our-story') }}" class="sri-nav-story">
                Success Story
            </a>
        </div>

    </div>
</nav>

    {{-- 4. Mobile navigation --}}
    <nav id="mobileMenu" class="sri-mobile-nav" aria-label="Mobile navigation" aria-hidden="true">
        <a href="{{ route('home') }}" class="sri-mobile-link">Home</a>

        <div>
            <button id="mobileCategoryToggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="mobileCategoryMenu"
                    class="sri-mobile-category-toggle">
                Categories
                <span id="mobileCategoryArrow" aria-hidden="true">⌄</span>
            </button>

            <div id="mobileCategoryMenu" class="sri-mobile-category-list" hidden>
                @forelse($headerCategories as $category)
                    <a href="{{ url('/category/' . $category->slug) }}">{{ $category->name }}</a>
                @empty
                    <p class="py-2 text-sm text-gray-500">No categories available</p>
                @endforelse
                <a href="{{ url('/categories') }}" class="font-semibold text-[#24583b]">View All Categories →</a>
            </div>
        </div>

        <a href="{{ route('home') }}#products" class="sri-mobile-link">Shop</a>
        <a href="{{ route('our-story') }}" class="sri-mobile-link">About Us</a>
        <a href="{{ route('bath-powder.story') }}" class="sri-mobile-link">Bath Powder Story</a>
        <a href="{{ route('contact') }}" class="sri-mobile-link">Contact</a>

        @if(!$customer)
            <a href="{{ route('customer.login') }}" class="sri-mobile-account">Login / Register</a>
        @else
            <a href="{{ route('customer.profile') }}" class="sri-mobile-account">My Account</a>
        @endif
    </nav>
</header>

<script>
(function () {
    function initializeSriHeader() {
        const menuButton = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const categoryButton = document.getElementById('mobileCategoryToggle');
        const categoryMenu = document.getElementById('mobileCategoryMenu');
        const categoryArrow = document.getElementById('mobileCategoryArrow');
        const desktopMoreToggle = document.getElementById('desktopMoreToggle');
        const desktopMoreMenu = document.getElementById('desktopMoreMenu');

        if (desktopMoreToggle && desktopMoreMenu && desktopMoreToggle.dataset.initialized !== 'true') {
            desktopMoreToggle.dataset.initialized = 'true';

            desktopMoreToggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const opening = !desktopMoreMenu.classList.contains('is-open');
                desktopMoreMenu.classList.toggle('is-open', opening);
                desktopMoreToggle.setAttribute('aria-expanded', String(opening));
            });

            document.addEventListener('click', function (event) {
                if (!desktopMoreMenu.contains(event.target)) {
                    desktopMoreMenu.classList.remove('is-open');
                    desktopMoreToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }

        if (!menuButton || !mobileMenu || menuButton.dataset.initialized === 'true') {
            return;
        }

        menuButton.dataset.initialized = 'true';

        menuButton.addEventListener('click', function () {
            const opening = !mobileMenu.classList.contains('is-open');

            mobileMenu.classList.toggle('is-open', opening);
            mobileMenu.setAttribute('aria-hidden', String(!opening));
            menuButton.setAttribute('aria-expanded', String(opening));
            menuButton.setAttribute('aria-label', opening ? 'Close menu' : 'Open menu');

            if (!opening && categoryMenu && categoryButton) {
                categoryMenu.hidden = true;
                categoryButton.setAttribute('aria-expanded', 'false');
                if (categoryArrow) categoryArrow.textContent = '⌄';
            }
        });

       if (categoryButton && categoryMenu &&
    categoryButton.dataset.categoryInitialized !== 'true') {

    categoryButton.dataset.categoryInitialized = 'true';

    categoryButton.addEventListener('click', function () {
        const opening = categoryButton.getAttribute('aria-expanded') !== 'true';

        categoryMenu.hidden = !opening;
        categoryButton.setAttribute('aria-expanded', String(opening));

        if (categoryArrow) {
            categoryArrow.textContent = opening ? '⌃' : '⌄';
        }
    });
}

        // Close the mobile menu after choosing a navigation link.
        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.remove('is-open');
                mobileMenu.setAttribute('aria-hidden', 'true');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Open menu');
            });
        });

        // Reset mobile navigation when switching to desktop width.
        window.addEventListener('resize', function () {
            if (window.innerWidth <= 900 && desktopMoreMenu && desktopMoreToggle) {
                desktopMoreMenu.classList.remove('is-open');
                desktopMoreToggle.setAttribute('aria-expanded', 'false');
            }

            if (window.innerWidth > 900) {
                mobileMenu.classList.remove('is-open');
                mobileMenu.setAttribute('aria-hidden', 'true');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Open menu');
                if (categoryMenu && categoryButton) {
                    categoryMenu.hidden = true;
                    categoryButton.setAttribute('aria-expanded', 'false');
                    if (categoryArrow) categoryArrow.textContent = '⌄';
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeSriHeader);
    } else {
        initializeSriHeader();
    }
})();
</script>
