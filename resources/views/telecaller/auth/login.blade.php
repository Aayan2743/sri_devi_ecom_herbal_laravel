
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telecaller Login - Sri Devi Herbals</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-green-700">
                Sri Devi Herbals
            </h1>
            <p class="text-gray-500 text-sm mt-2">
                Telecaller Portal
            </p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('telecaller.login.submit') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           focus:ring-2 focus:ring-green-500 focus:outline-none"
                    placeholder="Enter your email"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           focus:ring-2 focus:ring-green-500 focus:outline-none"
                    placeholder="Enter your password"
                >
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>
            </div>

            <button
                type="submit"
                class="w-full bg-green-700 hover:bg-green-800 text-white
                       font-semibold py-3 rounded-lg transition">
                Login to Dashboard
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            Authorized Telecaller Access Only
        </p>

    </div>

</body>
</html>
