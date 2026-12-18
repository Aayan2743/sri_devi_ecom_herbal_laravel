
@extends('layouts.frontend')

@section('title', 'Customer Login | Sri Devi Herbals')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center bg-[#F3F6ED] px-4 py-12">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        {{-- Header --}}
        <div class="text-center mb-7">
            <h1 class="text-3xl font-bold text-[#23452F]">
                Welcome Back
            </h1>
            <p class="text-gray-500 mt-2">
                Login to your Sri Devi Herbals account.
            </p>
        </div>

        {{-- Messages --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('otp_sent'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-xl text-sm">
                {{ session('otp_sent') }}
            </div>
        @endif

        {{-- Login Tabs --}}
        <div class="grid grid-cols-2 gap-2 bg-[#F3F6ED] p-1.5 rounded-xl mb-7">

            <button
                type="button"
                id="passwordTab"
                onclick="showLogin('password')"
                class="py-3 rounded-lg font-semibold text-sm bg-[#24583B] text-white transition">
                Password Login
            </button>

            <button
                type="button"
                id="otpTab"
                onclick="showLogin('otp')"
                class="py-3 rounded-lg font-semibold text-sm text-[#24583B] transition">
                WhatsApp OTP
            </button>

        </div>

        {{-- ========================== --}}
        {{-- PASSWORD LOGIN - DEFAULT --}}
        {{-- ========================== --}}

        <div id="passwordSection">

            <form action="{{ route('customer.login.submit') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email or Mobile Number
                    </label>

                    <input
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        placeholder="Enter email or mobile number"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                    @error('login')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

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

                <div class="flex items-center mb-6">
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

        </div>

        {{-- ========================== --}}
        {{-- WHATSAPP OTP LOGIN --}}
        {{-- ========================== --}}

        <div id="otpSection" class="hidden">

            <p class="text-sm text-gray-500 mb-5">
                Login securely using a one-time password sent to your WhatsApp.
            </p>

            <form action="{{ route('customer.otp.send') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Mobile Number
                    </label>

                    <input
                        type="tel"
                        name="mobile"
                        value="{{ old('mobile', session('otp_mobile')) }}"
                        placeholder="Enter 10-digit mobile number"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        inputmode="numeric"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-700 outline-none">

                    @error('mobile')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#24583B] text-white font-semibold py-3.5 rounded-xl hover:bg-[#23452F] transition">
                    Send WhatsApp OTP
                </button>
            </form>

            @if(session('otp_sent') || $errors->has('otp'))

                <div class="mt-5 p-4 bg-green-50 rounded-xl">

                    <form action="{{ route('customer.otp.verify') }}" method="POST">
                        @csrf

                        <input
                            type="hidden"
                            name="mobile"
                            value="{{ old('mobile', session('otp_mobile')) }}">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Enter 6-Digit OTP
                        </label>

                        <input
                            type="text"
                            name="otp"
                            placeholder="Enter OTP"
                            maxlength="6"
                            pattern="[0-9]{6}"
                            inputmode="numeric"
                            required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 mb-3 outline-none focus:ring-2 focus:ring-green-700">

                        @error('otp')
                            <p class="text-red-600 text-sm mb-3">{{ $message }}</p>
                        @enderror

                        <button
                            type="submit"
                            class="w-full bg-gray-900 text-white font-semibold py-3.5 rounded-xl hover:bg-black transition">
                            Verify OTP & Login
                        </button>

                    </form>

                </div>

            @endif

        </div>

        {{-- Register --}}
        <p class="text-center text-sm text-gray-600 mt-7">
            Don't have an account?

            <a href="{{ route('customer.register') }}"
               class="text-[#24583B] font-semibold hover:underline">
                Create Account
            </a>
        </p>

    </div>

</div>

{{-- Tab Switching --}}
<script>
    function showLogin(type) {
        const passwordSection = document.getElementById('passwordSection');
        const otpSection = document.getElementById('otpSection');

        const passwordTab = document.getElementById('passwordTab');
        const otpTab = document.getElementById('otpTab');

        if (type === 'password') {
            passwordSection.classList.remove('hidden');
            otpSection.classList.add('hidden');

            passwordTab.className =
                'py-3 rounded-lg font-semibold text-sm bg-[#24583B] text-white transition';

            otpTab.className =
                'py-3 rounded-lg font-semibold text-sm text-[#24583B] transition';

        } else {
            passwordSection.classList.add('hidden');
            otpSection.classList.remove('hidden');

            otpTab.className =
                'py-3 rounded-lg font-semibold text-sm bg-[#24583B] text-white transition';

            passwordTab.className =
                'py-3 rounded-lg font-semibold text-sm text-[#24583B] transition';
        }
    }

    // Open OTP tab automatically after sending OTP or OTP validation errors.
    @if(session('otp_sent') || $errors->has('otp') || $errors->has('mobile'))
        showLogin('otp');
    @endif
</script>

@endsection
