
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to PayU | Sri Devi Herbals</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">

    <div class="bg-white rounded-xl shadow-md p-8 text-center max-w-md w-full mx-4">

        <div class="animate-spin rounded-full h-12 w-12 border-4 border-green-600 border-t-transparent mx-auto mb-5"></div>

        <h1 class="text-xl font-semibold text-gray-800">
            Redirecting to PayU
        </h1>

        <p class="text-gray-500 mt-2">
            Please wait while we securely redirect you to the payment gateway.
        </p>

        <p class="text-sm text-gray-400 mt-4">
            Do not refresh or close this page.
        </p>

        <form id="payuForm" action="{{ $paymentUrl }}" method="POST">

            @foreach($params as $key => $value)
                <input type="hidden"
                       name="{{ $key }}"
                       value="{{ $value }}">
            @endforeach

            <noscript>
                <button type="submit"
                    class="mt-5 bg-green-600 text-white px-6 py-3 rounded-lg">
                    Continue to PayU
                </button>
            </noscript>

        </form>

    </div>

    <script>
        document.getElementById('payuForm').submit();
    </script>

</body>
</html>
