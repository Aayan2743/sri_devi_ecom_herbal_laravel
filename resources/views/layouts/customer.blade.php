
@extends('layouts.frontend')

@section('title', 'My Account - Sri Devi Herbals')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                My Account
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage your orders, addresses and account details.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Customer Sidebar --}}
            <aside class="lg:col-span-3">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                    {{-- Customer Profile --}}
                    <div class="p-5 border-b border-gray-200 text-center">
                        @php
    $customer = Auth::guard('customer')->user();
@endphp
                      <img
    src="{{ $customer->profile_image
        ? asset('storage/' . $customer->profile_image)
        : asset('images/customer-avatar.png') }}"
    alt="Customer"
    class="w-20 h-20 rounded-full mx-auto object-cover border"
>
                        <h3 class="mt-3 font-semibold text-gray-900">
                            {{ auth('customer')->user()->name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ auth('customer')->user()->email }}
                        </p>

                    </div>

                    {{-- Sidebar Navigation --}}
                    <nav class="p-3 space-y-1">

                        <a href="{{ route('customer.profile') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
                           {{ request()->routeIs('customer.profile') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="fa-solid fa-gauge w-5"></i>
                            Dashboard
                        </a>

                        {{-- Orders --}}
                      <a href="{{ route('customer.orders.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
                        {{ request()->routeIs('customer.orders.*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">

                            <i class="fa-solid fa-box w-5"></i>
                            My Orders

                        </a>

                       
{{-- My Wishlist --}}
<a href="{{ route('customer.wishlist.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
   {{ request()->routeIs('customer.wishlist.*')
        ? 'bg-green-50 text-green-700'
        : 'text-gray-700 hover:bg-gray-50' }}">

    <i class="fa-solid fa-heart w-5"></i>
    My Wishlist

</a>

                        {{-- Addresses --}}
                        <a href="{{ route('customer.addresses.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
                           {{ request()->routeIs('customer.addresses.*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="fa-solid fa-location-dot w-5"></i>
                            My Addresses
                        </a>

                        {{-- Account Details --}}
                       <a href="{{ route('customer.account.edit') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
   {{ request()->routeIs('customer.account.*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">

    <i class="fa-solid fa-user-pen w-5"></i>
    Account Details

</a>

                        <div class="border-t border-gray-200 my-2"></div>

                        {{-- Logout --}}
                        <form action="{{ route('customer.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-right-from-bracket w-5"></i>
                                Logout
                            </button>
                        </form>

                    </nav>
                </div>
            </aside>

            {{-- Main Content --}}
            <main class="lg:col-span-9">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-7 min-h-[400px]">

                    @if(session('success'))
                        <div class="mb-5 p-3 rounded-lg bg-green-50 text-green-700 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('customer-content')

                </div>
            </main>

        </div>
    </div>
</div>
@endsection
