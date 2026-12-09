
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Sri Devi Herbals</title>
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
      rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen">

    {{-- Mobile overlay --}}
    <div id="sidebarOverlay"
         class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="adminSidebar"
        class="fixed top-0 left-0 z-50 h-screen w-64 bg-gray-900 text-gray-200
               transition-all duration-300 -translate-x-full lg:translate-x-0">

        {{-- Logo --}}
        <div class="h-16 flex items-center justify-between px-5 border-b border-gray-700">
            <span class="sidebar-text text-lg font-bold whitespace-nowrap">
                Sri Devi Herbals
            </span>
            <span class="sidebar-short hidden text-xl font-bold">SD</span>

            <button id="desktopSidebarToggle"
                class="hidden lg:block text-gray-400 hover:text-white"
                type="button" aria-label="Collapse sidebar">
                ☰
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="p-3 space-y-2 overflow-y-auto h-[calc(100vh-64px)]">

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'bg-green-700 text-white' : '' }}"
               title="Dashboard">
                <span>📊</span>
                <span class="sidebar-text">Dashboard</span>
            </a>

            {{-- Catalogue --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="catalogue">
                    <span>📦</span>
                    <span class="sidebar-text flex-1 text-left">Catalogue</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="catalogue" class="submenu hidden pl-9 space-y-1">
                    <a href="{{ route('admin.categories.index') }}" class="submenu-link">Categories</a>
                  <a href="{{ route('admin.products.index') }}"
                        class="submenu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            Products
                        </a>
                   <a href="{{ route('admin.product-variants.index') }}"
                        class="submenu-link {{ request()->routeIs('admin.product-variants.*') || request()->routeIs('admin.products.variants.*') ? 'active' : '' }}">
                            Product Variants
                        </a>
                    <a href="#" class="submenu-link">Product Images</a>
                  <a href="{{ route('admin.brands.index') }}"
                    class="submenu-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                        Brands
                    </a>
                 <a href="{{ route('admin.attributes.index') }}"
                    class="submenu-link {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }}">
                        Attributes
                    </a>
                    <a href="#" class="submenu-link">Reviews</a>
                </div>
            </div>

            {{-- Inventory --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="inventory">
                    <span>🏬</span>
                    <span class="sidebar-text flex-1 text-left">Inventory</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="inventory" class="submenu hidden pl-9 space-y-1">
                    <a href="#" class="submenu-link">Stock Management</a>
                    <a href="#" class="submenu-link">Stock History</a>
                    <a href="#" class="submenu-link">Low Stock</a>
                </div>
            </div>

            {{-- Sales --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="sales">
                    <span>🛒</span>
                    <span class="sidebar-text flex-1 text-left">Sales</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="sales" class="submenu hidden pl-9 space-y-1">
                   <a href="{{ route('admin.orders.index') }}"
   class="submenu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
    Orders
</a>
                    <a href="#" class="submenu-link">Order Items</a>
                    <a href="#" class="submenu-link">Payments</a>
                    <a href="#" class="submenu-link">Refunds</a>
                    <a href="{{ route('admin.shipments.index') }}"
                       class="submenu-link {{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
                        Shipping
                    </a>

                    
             
                    <a href="{{ route('admin.coupons.index') }}"
                       class="submenu-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                        Coupons
                    </a>
                </div>
            </div>

            {{-- Customers --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="customers">
                    <span>👥</span>
                    <span class="sidebar-text flex-1 text-left">Customers</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="customers" class="submenu hidden pl-9 space-y-1">
                   
    <a href="{{ route('admin.customers.index') }}"
       class="submenu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
        All Customers
    </a>
                    <a href="#" class="submenu-link">Addresses</a>
                    <a href="#" class="submenu-link">Affiliate Marketers</a>
                    <a href="{{ route('admin.telecallers.index') }}" class="submenu-link">Telecallers</a>
                </div>
            </div>

            {{-- Website --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="website">
                    <span>🌐</span>
                    <span class="sidebar-text flex-1 text-left">Website</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="website" class="submenu hidden pl-9 space-y-1">
                  <a href="{{ route('admin.banners.index') }}"
   class="submenu-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
    Banners
</a>
                    <a href="{{ route('admin.pages.index') }}"
   class="submenu-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
    Pages
</a>
                   <a href="{{ route('admin.blog-categories.index') }}"
   class="submenu-link {{ request()->routeIs('admin.blog-categories.*', 'admin.blogs.*') ? 'active' : '' }}">
    Blog Categories
</a>
                    {{-- <a href="#" class="submenu-link">Success Stories</a>
                    <a href="#" class="submenu-link">Contact Messages</a> --}}
                </div>
            </div>

            {{-- Reports --}}
            <div class="menu-group">
                <button type="button" class="menu-toggle sidebar-link w-full"
                        data-menu="reports">
                    <span>📈</span>
                    <span class="sidebar-text flex-1 text-left">Reports</span>
                    <span class="sidebar-text">⌄</span>
                </button>

                <div id="reports" class="submenu hidden pl-9 space-y-1">
                    <a href="#" class="submenu-link">Sales Report</a>
                    <a href="#" class="submenu-link">Product Report</a>
                    <a href="#" class="submenu-link">Inventory Report</a>
                </div>
            </div>

            {{-- Settings --}}
            <a href="#" class="sidebar-link" title="Settings">
                <span>⚙️</span>
                <span class="sidebar-text">Settings</span>
            </a>

        </nav>
    </aside>

    {{-- Main content --}}
    <div id="mainContent" class="min-h-screen transition-all duration-300 lg:ml-64">

        {{-- Header --}}
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-4 md:px-6 sticky top-0 z-30">

            <div class="flex items-center gap-4">
                <button id="mobileSidebarToggle"
                    class="lg:hidden text-2xl" type="button">
                    ☰
                </button>

                <button id="desktopCollapseToggle"
                    class="hidden lg:block text-xl text-gray-600"
                    type="button" aria-label="Toggle sidebar">
                    ☰
                </button>

                <h1 class="font-semibold text-gray-800">
                    @yield('page-heading', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-3">

                     <a href="{{ route('home') }}"
   target="_blank"
   title="Visit Website"
   aria-label="Visit Website"
   class="w-9 h-9 flex items-center justify-center rounded-lg
          border border-gray-200 text-gray-600
          hover:bg-green-50 hover:text-green-700 hover:border-green-200
          transition">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="20" height="20"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/>
        <path d="M2 12h20"/>
        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
    </svg>
</a>

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold text-gray-800">
                       {{ auth()->user()?->name ?? 'Guest' }}
                    </p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>

             @php
    $admin = auth()->user();
@endphp

@if($admin->profile_image && file_exists(public_path('storage/' . $admin->profile_image)))
    <img
        src="{{ asset('storage/' . $admin->profile_image) }}"
        alt="{{ $admin->name }}"
        class="h-9 w-9 rounded-full object-cover border border-gray-200"
    >
@else
    <div class="h-9 w-9 rounded-full bg-green-700 text-white flex items-center justify-center font-bold">
        {{ strtoupper(substr($admin->name, 0, 1)) }}
    </div>
@endif
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 md:p-6">
            @yield('content')
        </main>

    </div>
</div>

{{-- Shared Image Editor --}}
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

<style>
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 8px;
        color: #d1d5db;
        font-size: 14px;
        transition: background .2s;
    }

    .sidebar-link:hover {
        background: #374151;
        color: white;
    }

    .submenu-link {
        display: block;
        padding: 9px 10px;
        color: #9ca3af;
        font-size: 13px;
        border-radius: 6px;
    }

    .submenu-link:hover {
        color: white;
        background: #374151;
    }

    /* Collapsed desktop sidebar */
    @media (min-width: 1024px) {
        body.sidebar-collapsed #adminSidebar {
            width: 76px;
        }

        body.sidebar-collapsed #mainContent {
            margin-left: 76px;
        }

        body.sidebar-collapsed .sidebar-text {
            display: none;
        }

        body.sidebar-collapsed .sidebar-short {
            display: inline;
        }

        body.sidebar-collapsed .sidebar-link {
            justify-content: center;
        }

        body.sidebar-collapsed .submenu {
            display: none !important;
        }
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    // Desktop collapse / expand
    function toggleDesktopSidebar() {
        document.body.classList.toggle('sidebar-collapsed');
    }

    document.getElementById('desktopSidebarToggle')
        ?.addEventListener('click', toggleDesktopSidebar);

    document.getElementById('desktopCollapseToggle')
        ?.addEventListener('click', toggleDesktopSidebar);

    // Mobile sidebar
    document.getElementById('mobileSidebarToggle')
        ?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

    function closeMobileSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    overlay.addEventListener('click', closeMobileSidebar);

    // Expand / collapse menu groups
    document.querySelectorAll('.menu-toggle').forEach(button => {
        button.addEventListener('click', () => {
            if (document.body.classList.contains('sidebar-collapsed')) {
                document.body.classList.remove('sidebar-collapsed');
            }

            const menuId = button.dataset.menu;
            const submenu = document.getElementById(menuId);

            submenu.classList.toggle('hidden');
        });
    });
</script>


<script>

document.addEventListener('DOMContentLoaded', function () {

    // Prevent duplicate form submissions globally
    document.querySelectorAll('form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            // Allow SweetAlert delete confirmation to run first
            if (form.dataset.confirm && !form.dataset.confirmed) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            const submitButtons = form.querySelectorAll(
                'button[type="submit"], button:not([type])'
            );

            submitButtons.forEach(function (button) {

                button.dataset.originalHtml = button.innerHTML;
                button.disabled = true;

                button.classList.add('opacity-60', 'cursor-not-allowed');

                button.innerHTML = `
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin"
                             viewBox="0 0 24 24"
                             fill="none">
                            <circle cx="12" cy="12" r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                    opacity=".25"/>
                            <path d="M4 12a8 8 0 018-8"
                                  stroke="currentColor"
                                  stroke-width="4"
                                  stroke-linecap="round"/>
                        </svg>
                        Processing...
                    </span>
                `;
            });
        });
    });

});



document.addEventListener('DOMContentLoaded', function () {

    // Global success message
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: @js(session('success')),
            timer: 2500,
            showConfirmButton: false
        });
    @endif

    // Global error message
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: @js(session('error')),
            confirmButtonColor: '#15803d'
        });
    @endif

    // Global validation errors
    @if($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Please check your input',
            html: `
                <ul style="text-align:left;">
                    @foreach($errors->all() as $error)
                        <li>{{ Illuminate\Support\Js::from($error) }}</li>
                    @endforeach
                </ul>
            `,
            confirmButtonColor: '#15803d'
        });
    @endif

    // Global delete confirmation
    document.querySelectorAll('form[data-confirm]').forEach(function(form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: form.dataset.confirm || 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});
</script>

</body>
</html>
