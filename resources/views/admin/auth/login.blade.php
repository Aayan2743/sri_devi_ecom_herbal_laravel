
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Sri Devi Herbals</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3F5E9] flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 md:p-10">

        {{-- Header --}}
        <div class="text-center">

            <div class="w-16 h-16 rounded-full bg-[#24583B] text-white flex items-center justify-center text-3xl mx-auto">
                🌿
            </div>

            <h1 class="text-2xl font-bold text-[#24583B] mt-5">
                Sri Devi Herbals
            </h1>

            <p class="text-xs tracking-[3px] text-gray-400 mt-2">
                ADMINISTRATION
            </p>

            <h2 class="text-xl font-semibold text-gray-800 mt-8">
                Welcome Back
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Sign in to manage your website
            </p>

        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl text-sm mt-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded-xl text-sm mt-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Login Tabs --}}
        <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1.5 rounded-xl mt-8">

            <button
                type="button"
                id="passwordTab"
                onclick="showLoginTab('password')"
                class="py-3 rounded-lg text-sm font-semibold transition">
                <span class="mr-1">🔐</span>
                Password Login
            </button>

            <button
                type="button"
                id="otpTab"
                onclick="showLoginTab('otp')"
                class="py-3 rounded-lg text-sm font-semibold transition">
                <span class="mr-1">📱</span>
                WhatsApp OTP
            </button>

        </div>

        {{-- ========================================= --}}
        {{-- PASSWORD LOGIN --}}
        {{-- ========================================= --}}

        <div id="passwordSection">

            <form
                action="{{ route('admin.login.submit') }}"
                method="POST"
                class="mt-7 space-y-5">

                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@example.com"
                        required
                        autocomplete="username"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
                </div>

                {{-- Remember --}}
                <label class="flex items-center gap-2 text-sm text-gray-500">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-gray-300">

                    Remember me
                </label>

                <button
                    type="submit"
                    class="w-full bg-[#24583B] text-white py-4 rounded-xl font-semibold hover:bg-[#183F29] transition">
                    Sign In →
                </button>

            </form>

        </div>

        {{-- ========================================= --}}
        {{-- WHATSAPP OTP LOGIN --}}
        {{-- ========================================= --}}

        <div id="otpSection" class="hidden">

            @if(session('admin_otp_sent'))

                {{-- OTP Verification --}}
                <div class="text-center mt-7 mb-6">

                    <div class="w-14 h-14 rounded-full bg-green-50 flex items-center justify-center text-2xl mx-auto">
                        📲
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mt-4">
                        Verify WhatsApp OTP
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Enter the 6-digit code sent to
                    </p>

                    <p class="text-[#24583B] font-bold mt-1">
                        +91 {{ session('admin_otp_mobile') }}
                    </p>

                </div>

                <form
                    action="{{ route('admin.otp.verify') }}"
                    method="POST"
                    class="space-y-5">

                    @csrf

                    <input
                        type="hidden"
                        name="mobile"
                        value="{{ session('admin_otp_mobile') }}">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Enter OTP
                        </label>

                        <input
                            type="text"
                            name="otp"
                            maxlength="6"
                            minlength="6"
                            pattern="[0-9]{6}"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            placeholder="000000"
                            required
                            autofocus
                            class="w-full border border-gray-200 rounded-xl px-4 py-4 text-center text-2xl tracking-[10px] font-bold outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#24583B] text-white py-4 rounded-xl font-semibold hover:bg-[#183F29] transition">
                        Verify OTP & Sign In →
                    </button>

                </form>

                {{-- Resend OTP --}}
                <form
                    action="{{ route('admin.otp.send') }}"
                    method="POST"
                    class="mt-4">

                    @csrf

                    <input
                        type="hidden"
                        name="mobile"
                        value="{{ session('admin_otp_mobile') }}">

                    <button
                        type="submit"
                        class="w-full text-[#24583B] text-sm font-semibold py-2 hover:underline">
                        Resend WhatsApp OTP
                    </button>

                </form>

                <p class="text-center text-xs text-gray-400 mt-2">
                    OTP is valid for 5 minutes.
                </p>

            @else

                {{-- Send OTP Form --}}
                <form
                    action="{{ route('admin.otp.send') }}"
                    method="POST"
                    class="mt-7 space-y-5">

                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Admin Mobile Number
                        </label>

                        <div class="flex">

                            <span class="flex items-center px-4 bg-gray-100 border border-r-0 border-gray-200 rounded-l-xl text-gray-600 font-semibold">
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
                                class="w-full min-w-0 border border-gray-200 rounded-r-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">

                        </div>

                        <p class="text-xs text-gray-400 mt-2">
                            Enter the WhatsApp number registered with your admin account.
                        </p>

                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#24583B] text-white py-4 rounded-xl font-semibold hover:bg-[#183F29] transition">
                        Send WhatsApp OTP →
                    </button>

                </form>

            @endif

        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-8">
            © {{ date('Y') }} Sri Devi Herbals. All rights reserved.
        </p>

    </div>

    {{-- Tab Switching --}}
    <script>
        function showLoginTab(tab) {

            const passwordSection = document.getElementById('passwordSection');
            const otpSection = document.getElementById('otpSection');

            const passwordTab = document.getElementById('passwordTab');
            const otpTab = document.getElementById('otpTab');

            const activeClass = 'bg-[#24583B] text-white shadow';
            const inactiveClass = 'text-gray-500 hover:text-[#24583B]';

            if (tab === 'otp') {

                passwordSection.classList.add('hidden');
                otpSection.classList.remove('hidden');

                otpTab.className = `py-3 rounded-lg text-sm font-semibold transition ${activeClass}`;
                passwordTab.className = `py-3 rounded-lg text-sm font-semibold transition ${inactiveClass}`;

            } else {

                otpSection.classList.add('hidden');
                passwordSection.classList.remove('hidden');

                passwordTab.className = `py-3 rounded-lg text-sm font-semibold transition ${activeClass}`;
                otpTab.className = `py-3 rounded-lg text-sm font-semibold transition ${inactiveClass}`;

            }
        }

        // Keep OTP tab selected after sending OTP or validation errors.
        @if(session('admin_otp_tab') || session('admin_otp_sent') || $errors->has('mobile') || $errors->has('otp'))
            showLoginTab('otp');
        @else
            showLoginTab('password');
        @endif
    </script>

</body>
</html>
