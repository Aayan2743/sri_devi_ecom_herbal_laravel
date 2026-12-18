
@extends('layouts.frontend')

@section('title', 'Create Account | Sri Devi Herbals')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center bg-[#F3F6ED] px-4 py-12">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-[#23452F]">
                @if(session('registration_otp_sent'))
                    Verify Your Mobile
                @else
                    Create Account
                @endif
            </h1>

            <p class="text-gray-500 mt-2">
                @if(session('registration_otp_sent'))
                    Enter the OTP sent to your WhatsApp number.
                @else
                    Join Sri Devi Herbals and enjoy natural wellness.
                @endif
            </p>

        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-5 bg-green-50 border border-green-200 text-green-700 rounded-xl p-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('registration_otp_sent'))

            {{-- OTP Verification --}}
            <div class="text-center mb-6">

                <div class="text-4xl mb-3">📱</div>

                <p class="text-gray-600 text-sm">
                    WhatsApp OTP sent to
                </p>

                <p class="text-[#24583B] font-bold text-lg mt-1">
                    +91 {{ session('registration_mobile') }}
                </p>

            </div>

            <form action="{{ route('customer.register.verify') }}" method="POST">
                @csrf

                <input
                    type="hidden"
                    name="mobile"
                    value="{{ session('registration_mobile') }}"
                >

                <div class="mb-6">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Enter 6-Digit OTP
                    </label>

                    <input
                        type="text"
                        name="otp"
                        maxlength="6"
                        minlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        placeholder="Enter OTP"
                        required
                        autofocus
                        class="w-full border border-gray-300 rounded-xl px-4 py-4 text-center text-2xl tracking-[0.5em] font-bold focus:ring-2 focus:ring-green-700 outline-none"
                    >

                    @error('otp')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="w-full bg-[#24583B] text-white font-semibold py-3.5 rounded-xl hover:bg-[#23452F] transition">
                    Verify OTP & Create Account
                </button>

            </form>

            {{-- Resend OTP --}}
            <form action="{{ route('customer.register.submit') }}" method="POST" class="mt-4">
                @csrf

                <input type="hidden" name="name" value="{{ session('registration_name') }}">
                <input type="hidden" name="mobile" value="{{ session('registration_mobile') }}">
                <input type="hidden" name="email" value="{{ session('registration_email') }}">

                <button
                    type="submit"
                    class="w-full text-[#24583B] font-semibold py-2 hover:underline">
                    Resend WhatsApp OTP
                </button>
            </form>

        @else

            {{-- Registration Form --}}
            <form action="{{ route('customer.register.submit') }}" method="POST">
                @csrf

                {{-- Name --}}
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autocomplete="name"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Email --}}
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                        <span class="text-gray-400 font-normal">(Optional)</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autocomplete="email"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Mobile --}}
                <div class="mb-6">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        WhatsApp Mobile Number <span class="text-red-500">*</span>
                    </label>

                    <div class="flex">

                        <span class="flex items-center px-4 bg-gray-100 border border-r-0 border-gray-300 rounded-l-xl text-gray-600 font-semibold">
                            +91
                        </span>

                        <input
                            type="tel"
                            name="mobile"
                            value="{{ old('mobile') }}"
                            placeholder="10-digit mobile number"
                            maxlength="10"
                            minlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            autocomplete="tel-national"
                            required
                            class="w-full min-w-0 border border-gray-300 rounded-r-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        We will send an OTP to verify your WhatsApp number.
                    </p>

                    @error('mobile')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-[#24583B] text-white font-semibold py-3.5 rounded-xl hover:bg-[#23452F] transition">
                    Send WhatsApp OTP
                </button>

            </form>

        @endif

        {{-- Login Link --}}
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
