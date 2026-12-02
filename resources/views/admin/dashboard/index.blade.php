
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard Overview')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-[#234A32]">
        Welcome, {{ auth()->user()->name }} 👋
    </h1>
    <p class="text-gray-500 mt-2">
        Here's what's happening with your store.
    </p>
</div>

<!-- STATISTICS -->
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">

    @foreach([
        ['title' => 'Total Products', 'value' => '42', 'icon' => '📦'],
        ['title' => 'Total Orders', 'value' => '128', 'icon' => '🛒'],
        ['title' => 'Customers', 'value' => '86', 'icon' => '👥'],
        ['title' => 'Total Revenue', 'value' => '₹45,800', 'icon' => '💰'],
    ] as $stat)

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">{{ $stat['title'] }}</p>
                <span class="text-2xl">{{ $stat['icon'] }}</span>
            </div>

            <h2 class="text-3xl font-bold text-[#24583B] mt-5">
                {{ $stat['value'] }}
            </h2>
        </div>

    @endforeach

</div>

<!-- QUICK ACTIONS -->
<div class="mt-10">
    <h2 class="text-xl font-bold text-[#234A32] mb-5">
        Quick Actions
    </h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <a href="#" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <span class="text-3xl">➕</span>
            <h3 class="font-semibold mt-4 text-[#24583B]">Add Product</h3>
            <p class="text-sm text-gray-500 mt-2">Create a new product.</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <span class="text-3xl">📂</span>
            <h3 class="font-semibold mt-4 text-[#24583B]">Add Category</h3>
            <p class="text-sm text-gray-500 mt-2">Manage product categories.</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <span class="text-3xl">🛒</span>
            <h3 class="font-semibold mt-4 text-[#24583B]">View Orders</h3>
            <p class="text-sm text-gray-500 mt-2">Manage customer orders.</p>
        </a>

        <a href="#" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <span class="text-3xl">💬</span>
            <h3 class="font-semibold mt-4 text-[#24583B]">Messages</h3>
            <p class="text-sm text-gray-500 mt-2">View customer enquiries.</p>
        </a>

    </div>
</div>

@endsection
