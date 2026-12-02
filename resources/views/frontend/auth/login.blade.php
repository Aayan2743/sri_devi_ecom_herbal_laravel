@extends('layouts.frontend')

@section('title', 'Customer Login | Sri Devi Herbals')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center bg-[#F3F6ED] px-4 py-12">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-[#23452F]">
                Welcome Back
            </h1>

            <p class="text-gray-500 mt-2">
                Login to your Sri Devi Herbals account.
            </p>

        </div>

        <form action="{{ route('customer.login.submit') }}" method="POST">
            @csrf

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
                    autofocus
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('email')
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
                    placeholder="Enter your password"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center justify-between mb-6">

                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-gray-300 text-green-700">

                    Remember Me
                </label>

            </div>

            <button
                type="submit"
                class="w-full bg-[#24583B] text-white font-semibold py-3.5 rounded-xl hover:bg-[#23452F] transition">
                Login
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?

            <a href="{{ route('customer.register') }}"
               class="text-[#24583B] font-semibold hover:underline">
                Create Account
            </a>
        </p>

    </div>

</div>

@endsection