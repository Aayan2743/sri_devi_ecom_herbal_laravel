@extends('layouts.frontend')

@section('title', 'My Account | Sri Devi Herbals')

@section('content')

<div class="max-w-5xl mx-auto px-4 py-12">

    <h1 class="text-3xl font-bold text-[#23452F] mb-8">
        My Account
    </h1>

    <div class="bg-white border rounded-2xl shadow-sm p-6">

        <h2 class="text-xl font-semibold text-gray-800 mb-5">
            Personal Information
        </h2>

        <div class="space-y-4">

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold">{{ $customer->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold">{{ $customer->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Mobile</p>
                <p class="font-semibold">{{ $customer->mobile ?: 'Not provided' }}</p>
            </div>

        </div>

        <form action="{{ route('customer.logout') }}" method="POST" class="mt-8">
            @csrf

            <button type="submit"
                class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700">
                Logout
            </button>
        </form>

    </div>

</div>

@endsection