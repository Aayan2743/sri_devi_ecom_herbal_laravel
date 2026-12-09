
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Telecaller Dashboard') - Sri Devi Herbals</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

@php
    $telecaller = Auth::guard('telecaller')->user();
@endphp

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside id="telecallerSidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200
               transform -translate-x-full transition-transform duration-300
               md:translate-x-0 md:static md:flex md:flex-col">

        <!-- Logo -->
        <div class="h-20 px-6 flex items-center border-b border-gray-200">
            <div>
                <h1 class="text-xl font-bold text-green-700">Sri Devi Herbals</h1>
                <p class="text-xs text-gray-500">Telecaller Management</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-2">

            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                Main Menu
            </p>

            <a href="{{ route('telecaller.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg
               {{ request()->routeIs('telecaller.dashboard') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <span class="text-lg">▦</span>
                <span>Dashboard</span>
            </a>

            <p class="px-3 pt-5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                Customer Management
            </p>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                <span class="text-lg">♙</span>
                <span>My Customers</span>
            </a>

          



               <a href="{{ route('telecaller.calling-records.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                {{ request()->routeIs('telecaller.orders.index*')
                        ? 'bg-green-50 text-green-700 font-semibold'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                    <span class="text-lg">☎</span>
                    <span>Call History</span>
                </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                <span class="text-lg">◷</span>
                <span>Follow-ups</span>
            </a>

            <p class="px-3 pt-5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                Sales Management
            </p>

          

             <a href="{{ route('telecaller.orders.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                {{ request()->routeIs('telecaller.orders.index*')
                        ? 'bg-green-50 text-green-700 font-semibold'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                    <span class="text-lg">📋</span>
                    <span>My Orders</span>
                </a>

            <a href="{{ route('telecaller.checkout.drafts') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                {{ request()->routeIs('telecaller.checkout.drafts*')
                        ? 'bg-green-50 text-green-700 font-semibold'
                        : 'text-gray-600 hover:bg-gray-100' }}">

                    <span class="text-lg">📋</span>
                    <span>Checkout Drafts</span>
                </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                <span class="text-lg">📊</span>
                <span>My Reports</span>
            </a>

            <a href="{{ route('telecaller.calling-records.index') }}"
   class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-green-50">
    <i class="fas fa-phone-volume w-5"></i>
    <span>Calling Records</span>
</a>




         

        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-200">
            <form method="POST" action="{{ route('telecaller.logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3
                           rounded-lg text-red-600 hover:bg-red-50 transition">
                    <span>↪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Mobile Overlay -->
    <div id="telecallerOverlay"
         class="fixed inset-0 bg-black/40 z-30 hidden md:hidden">
    </div>

    <!-- Main Content -->
    <div class="flex-1 min-w-0">

        <!-- Top Header -->
        <header class="h-20 bg-white border-b border-gray-200
                       px-4 md:px-8 flex items-center justify-between">

            <div class="flex items-center gap-4">

                <button id="telecallerMenuButton"
                    type="button"
                    class="md:hidden text-gray-600 text-2xl">
                    ☰
                </button>

                <div>
                    <h2 class="text-lg font-semibold">
                        @yield('page-heading', 'Dashboard')
                    </h2>
                    <p class="text-xs text-gray-500">
                        Sri Devi Herbals / Telecaller Panel
                    </p>
                </div>

            </div>

            <!-- Profile -->
            <div class="flex items-center gap-3">

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold">
                        {{ $telecaller->name }}
                    </p>
                    <p class="text-xs text-gray-500">Telecaller</p>
                </div>

                <div class="w-10 h-10 rounded-full bg-green-100
                            text-green-700 flex items-center justify-center
                            font-bold uppercase">
                    {{ substr($telecaller->name, 0, 1) }}
                </div>

            </div>

        </header>

        <!-- Page Content -->
        <main class="p-4 md:p-8">

            @if(session('success'))
                <div class="mb-5 p-4 rounded-lg bg-green-50
                            border border-green-200 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-lg bg-red-50
                            border border-red-200 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

<!-- Mobile Sidebar Script -->
<script>
    const menuButton = document.getElementById('telecallerMenuButton');
    const sidebar = document.getElementById('telecallerSidebar');
    const overlay = document.getElementById('telecallerOverlay');

    function openTelecallerSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    function closeTelecallerSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    menuButton?.addEventListener('click', openTelecallerSidebar);
    overlay?.addEventListener('click', closeTelecallerSidebar);
</script>

</body>
</html>
