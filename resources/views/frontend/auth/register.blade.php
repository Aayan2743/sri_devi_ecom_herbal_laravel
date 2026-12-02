@extends('layouts.frontend')

@section('title', 'Create Account | Sri Devi Herbals')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center bg-[#F3F6ED] px-4 py-12">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-[#23452F]">
                Create Account
            </h1>

            <p class="text-gray-500 mt-2">
                Join Sri Devi Herbals and enjoy natural wellness.
            </p>

        </div>

        <form action="{{ route('customer.register.submit') }}" method="POST">
            @csrf

            {{-- Name --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mobile --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Mobile Number
                </label>

                <input
                    type="tel"
                    name="mobile"
                    value="{{ old('mobile') }}"
                    placeholder="Enter your mobile number"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('mobile')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Minimum 8 characters"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">
            </div>

            <button
                type="submit"
                class="w-full bg-[#24583B] text-white font-semibold py-3.5 rounded-xl hover:bg-[#23452F] transition">
                Create Account
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a href="{{ route('customer.login') }}"
               class="text-[#24583B] font-semibold hover:underline">
                Login
            </a>
        </p>

    </div>

</div>

@endsection