
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Telecaller Login - Sri Devi Herbals</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-2xl border border-green-100 overflow-hidden">

            <!-- Header -->
            <div class="bg-gradient-to-r from-green-800 to-emerald-600 px-8 py-9 text-center">

                <div class="w-16 h-16 rounded-2xl bg-white/15 border border-white/20
                            flex items-center justify-center mx-auto mb-4">

                    <svg class="w-9 h-9 text-white" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.7"
                              d="M12 3l2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3z"/>
                    </svg>

                </div>

                <h1 class="text-2xl font-bold text-white">
                    Sri Devi Herbals
                </h1>

                <p class="text-green-100 text-sm mt-2">
                    Telecaller Management Portal
                </p>

            </div>

            <div class="p-7 sm:p-8">

                <!-- Notifications -->
                @if(session('success'))
                    <div class="mb-5 p-3 rounded-xl bg-green-50 border border-green-200
                                text-green-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200
                                text-red-700 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        Welcome Back!
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Choose your preferred login method.
                    </p>
                </div>

                <!-- Login Tabs -->
                <div class="grid grid-cols-2 gap-2 p-1.5 bg-gray-100 rounded-xl mb-7">

                    <button type="button"
                            id="passwordTab"
                            onclick="showTab('password')"
                            class="login-tab rounded-lg py-3 text-sm font-semibold
                                   transition-all">
                        Email & Password
                    </button>

                    <button type="button"
                            id="otpTab"
                            onclick="showTab('otp')"
                            class="login-tab rounded-lg py-3 text-sm font-semibold
                                   transition-all">
                        WhatsApp OTP
                    </button>

                </div>

                <!-- EMAIL PASSWORD LOGIN -->
                <div id="passwordPanel">

                    <form method="POST"
                          action="{{ route('telecaller.login.submit') }}">

                        @csrf

                        <div class="mb-5">

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Enter your email"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       focus:ring-2 focus:ring-green-500 focus:border-green-500
                                       outline-none transition"
                            >

                        </div>

                        <div class="mb-5">

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       focus:ring-2 focus:ring-green-500 focus:border-green-500
                                       outline-none transition"
                            >

                        </div>

                        <div class="mb-6">

                            <label class="flex items-center gap-2 text-sm text-gray-600">
                                <input type="checkbox" name="remember" value="1"
                                       class="rounded border-gray-300 text-green-700
                                              focus:ring-green-500">
                                Remember me
                            </label>

                        </div>

                        <button type="submit"
                                class="w-full bg-green-700 hover:bg-green-800
                                       text-white font-semibold py-3.5 rounded-xl
                                       shadow-lg shadow-green-700/20 transition">
                            Login to Dashboard
                        </button>

                    </form>

                </div>

                <!-- WHATSAPP OTP LOGIN -->
                <div id="otpPanel" class="hidden">

                    @if(session('telecaller_otp_sent'))

                        <!-- Verify OTP -->
                        <div class="text-center mb-6">

                            <div class="w-14 h-14 bg-green-100 rounded-full
                                        flex items-center justify-center mx-auto mb-3">

                                <svg class="w-7 h-7 text-green-700"
                                     fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M5 12l4 4L19 6"/>
                                </svg>

                            </div>

                            <h3 class="font-bold text-gray-800">
                                Verify Your WhatsApp
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                Enter the 6-digit OTP sent to
                            </p>

                            <p class="font-semibold text-green-700 mt-1">
                                +91 {{ session('telecaller_otp_mobile') }}
                            </p>

                        </div>

                        <form method="POST"
                              action="{{ route('telecaller.otp.verify') }}">

                            @csrf

                            <input type="hidden"
                                   name="mobile"
                                   value="{{ session('telecaller_otp_mobile') }}">

                            <div class="mb-5">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Enter 6-Digit OTP
                                </label>

                                <input
                                    type="text"
                                    name="otp"
                                    inputmode="numeric"
                                    pattern="[0-9]{6}"
                                    maxlength="6"
                                    minlength="6"
                                    required
                                    autofocus
                                    autocomplete="one-time-code"
                                    placeholder="000000"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-4
                                           text-center text-2xl tracking-[0.5em] font-bold
                                           focus:ring-2 focus:ring-green-500 outline-none"
                                >

                            </div>

                            <button type="submit"
                                    class="w-full bg-green-700 hover:bg-green-800
                                           text-white font-semibold py-3.5 rounded-xl
                                           transition shadow-lg shadow-green-700/20">
                                Verify & Login
                            </button>

                        </form>

                        <!-- Resend OTP -->
                        <form method="POST"
                              action="{{ route('telecaller.otp.send') }}"
                              class="mt-4 text-center">

                            @csrf

                            <input type="hidden"
                                   name="mobile"
                                   value="{{ session('telecaller_otp_mobile') }}">

                            <button type="submit"
                                    class="text-sm font-semibold text-green-700
                                           hover:text-green-900">
                                Resend WhatsApp OTP
                            </button>

                        </form>

                        <button type="button"
                                onclick="showTab('otp')"
                                class="w-full mt-4 text-sm text-gray-500 hover:text-gray-800">
                            Use another mobile number
                        </button>

                    @else

                        <!-- Send OTP -->
                        <div class="text-center mb-6">

                            <div class="w-14 h-14 bg-green-100 rounded-full
                                        flex items-center justify-center mx-auto mb-3">

                                <svg class="w-7 h-7 text-green-700"
                                     fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.5 1.2l-2.1 1.05a11 11 0 005.6 5.6l1.05-2.1a1 1 0 011.2-.5l3.6 1.2a1 1 0 01.68.95V18a2 2 0 01-2 2h-1C9.16 20 4 14.84 4 8V5z"/>
                                </svg>

                            </div>

                            <h3 class="font-bold text-gray-800">
                                Login with WhatsApp OTP
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                We'll send a secure OTP to your registered mobile.
                            </p>

                        </div>

                        <form method="POST"
                              action="{{ route('telecaller.otp.send') }}">

                            @csrf

                            <div class="mb-5">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Registered Mobile Number
                                </label>

                                <div class="flex">

                                    <span class="flex items-center px-4 bg-gray-100
                                                 border border-r-0 border-gray-200
                                                 rounded-l-xl text-gray-600 font-semibold">
                                        +91
                                    </span>

                                    <input
                                        type="tel"
                                        name="mobile"
                                        value="{{ old('mobile') }}"
                                        required
                                        maxlength="10"
                                        minlength="10"
                                        pattern="[0-9]{10}"
                                        inputmode="numeric"
                                        placeholder="Enter 10-digit mobile"
                                        class="w-full min-w-0 border border-gray-200
                                               rounded-r-xl px-4 py-3 focus:ring-2
                                               focus:ring-green-500 outline-none"
                                    >

                                </div>

                            </div>

                            <button type="submit"
                                    class="w-full bg-green-700 hover:bg-green-800
                                           text-white font-semibold py-3.5 rounded-xl
                                           transition shadow-lg shadow-green-700/20">
                                Send WhatsApp OTP
                            </button>

                        </form>

                    @endif

                </div>

                <!-- Footer -->
                <div class="border-t border-gray-100 mt-8 pt-5 text-center">

                    <p class="text-xs text-gray-400">
                        Authorized Telecaller Access Only
                    </p>

                    <p class="text-xs text-gray-400 mt-2">
                        Sri Devi Herbals &copy; {{ date('Y') }}
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Tab Script -->
    <script>
        function showTab(tab) {

            const passwordPanel = document.getElementById('passwordPanel');
            const otpPanel = document.getElementById('otpPanel');

            const passwordTab = document.getElementById('passwordTab');
            const otpTab = document.getElementById('otpTab');

            const activeClass = 'bg-white text-green-800 shadow-sm';
            const inactiveClass = 'text-gray-500 hover:text-gray-800';

            if (tab === 'otp') {

                passwordPanel.classList.add('hidden');
                otpPanel.classList.remove('hidden');

                passwordTab.className =
                    'login-tab rounded-lg py-3 text-sm font-semibold transition-all ' + inactiveClass;

                otpTab.className =
                    'login-tab rounded-lg py-3 text-sm font-semibold transition-all ' + activeClass;

            } else {

                otpPanel.classList.add('hidden');
                passwordPanel.classList.remove('hidden');

                otpTab.className =
                    'login-tab rounded-lg py-3 text-sm font-semibold transition-all ' + inactiveClass;

                passwordTab.className =
                    'login-tab rounded-lg py-3 text-sm font-semibold transition-all ' + activeClass;

            }
        }

        // Keep OTP tab open after sending or verifying OTP.
        @if(session('telecaller_otp_sent'))
            showTab('otp');
        @else
            showTab('password');
        @endif
    </script>

</body>
</html>
