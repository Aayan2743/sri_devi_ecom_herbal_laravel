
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

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm mt-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@example.com"
                    required
                    autofocus
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-500">
                <input type="checkbox" name="remember" value="1"
                    class="rounded border-gray-300">
                Remember me
            </label>

            <button type="submit"
                class="w-full bg-[#24583B] text-white py-4 rounded-xl font-semibold hover:bg-[#183F29] transition">
                Sign In →
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-8">
            © {{ date('Y') }} Sri Devi Herbals. All rights reserved.
        </p>

    </div>

</body>
</html>
