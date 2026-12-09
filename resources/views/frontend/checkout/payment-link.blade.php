
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Sri Devi Herbals</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="min-h-screen bg-gray-50">

    <header class="bg-white shadow-sm">
        <div class="mx-auto max-w-5xl px-4 py-5">
            <h1 class="text-2xl font-bold text-green-700">
                Sri Devi Herbals
            </h1>

            <p class="text-sm text-gray-500">
                Secure Customer Checkout
            </p>
        </div>
    </header>

    <main class="mx-auto max-w-5xl space-y-6 px-4 py-8">

        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <h2 class="text-lg font-bold text-green-800">
                Your Checkout Details
            </h2>

            <p class="mt-1 text-sm text-green-700">
                Please review your order details before proceeding to payment.
            </p>
        </div>

        {{-- CUSTOMER DETAILS --}}
        <section class="rounded-xl border bg-white p-5">
            <h3 class="mb-4 font-semibold text-gray-800">
                Customer Information
            </h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-gray-500">Name</p>
                    <p class="font-medium">
                        {{ $checkout->customer->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Mobile</p>
                    <p class="font-medium">
                        {{ $checkout->customer->mobile }}
                    </p>
                </div>
            </div>
        </section>

        {{-- PRODUCTS --}}
      
{{-- PRODUCTS --}}
<section class="rounded-xl border bg-white p-5">

    <h3 class="mb-5 font-semibold text-gray-800">
        Order Products
    </h3>

    <div class="space-y-5">

        @foreach($checkout->items as $item)

            @php
                $productImage = $item->product?->images?->first();

                $imageUrl = $productImage
                    ? \Illuminate\Support\Facades\Storage::url($productImage->image_path)
                    : asset('images/no-image.png');
            @endphp

            <div class="flex flex-wrap items-center gap-4 border-b pb-5 last:border-0">

                {{-- PRODUCT IMAGE --}}
                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-lg border bg-gray-50">

                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $item->product_name }}"
                        class="h-full w-full object-cover"
                        loading="lazy"
                    >

                </div>

                {{-- PRODUCT DETAILS --}}
                <div class="min-w-0 flex-1">

                    <h4 class="font-semibold text-gray-800">
                        {{ $item->product_name }}
                    </h4>

                    @if($item->variant_name)
                        <p class="mt-1 text-sm text-indigo-600">
                            {{ $item->variant_name }}
                        </p>
                    @endif

                    <p class="mt-1 text-sm text-gray-500">
                        SKU: {{ $item->sku ?? 'N/A' }}
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Quantity: {{ $item->quantity }}
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        ₹{{ number_format($item->unit_price, 2) }} each
                    </p>

                </div>

                {{-- PRICE --}}
                <div class="min-w-[100px] text-right">

                    <p class="font-bold text-gray-800">
                        ₹{{ number_format($item->line_total, 2) }}
                    </p>

                </div>

            </div>

        @endforeach

    </div>

</section>


        {{-- DELIVERY ADDRESS --}}
        <section class="rounded-xl border bg-white p-5">
            <h3 class="mb-3 font-semibold text-gray-800">
                Delivery Address
            </h3>

            @if($checkout->address)
                <p class="font-medium">
                    {{ $checkout->address->name }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $checkout->address->mobile }}
                </p>

                <p class="mt-2 text-sm text-gray-600">
                    {{ $checkout->address->address_line1 }}
                    {{ $checkout->address->address_line2 }}
                    {{ $checkout->address->landmark }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $checkout->address->city }},
                    {{ $checkout->address->state }} -
                    {{ $checkout->address->pincode }}
                </p>
            @else
                <p class="text-sm text-red-600">
                    Delivery address has not been selected.
                </p>
            @endif
        </section>

        {{-- ORDER SUMMARY --}}
        <section class="rounded-xl border bg-white p-5">

            <h3 class="mb-4 font-semibold text-gray-800">
                Payment Summary
            </h3>

            <div class="space-y-3 text-sm">

                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>

                    <span>
                        ₹{{ number_format($checkout->subtotal, 2) }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Discount</span>

                    <span class="text-red-600">
                        -₹{{ number_format($checkout->discount, 2) }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping</span>

                    <span>
                        ₹{{ number_format($checkout->shipping_charge, 2) }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Tax</span>

                    <span>
                        ₹{{ number_format($checkout->tax_amount, 2) }}
                    </span>
                </div>

                <div class="flex justify-between border-t pt-4 text-lg font-bold">
                    <span>Total Amount</span>

                    <span class="text-green-700">
                        ₹{{ number_format($checkout->total_amount, 2) }}
                    </span>
                </div>

            </div>

        <div class="mt-6">
    <button
        type="button"
        id="razorpay-pay-button"
        class="flex w-full items-center justify-center rounded-xl
               bg-green-700 px-6 py-4 font-semibold text-white
               shadow-lg transition hover:bg-green-800
               disabled:cursor-not-allowed disabled:opacity-60"
    >
        Pay ₹{{ number_format($checkout->total_amount, 2) }}
    </button>

    <p id="payment-message" class="mt-3 text-center text-sm text-gray-500">
        Secure payment powered by Razorpay.
    </p>
</div>

        </section>

        <p class="text-center text-xs text-gray-400">
            Sri Devi Herbals | Thank you for shopping with us.
        </p>

    </main>



    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const payButton = document.getElementById('razorpay-pay-button');
    const message = document.getElementById('payment-message');

    if (!payButton) return;

    payButton.addEventListener('click', async function () {

        payButton.disabled = true;
        payButton.textContent = 'Please wait...';

        try {
            const response = await fetch(
                @json(route('checkout.payment.razorpay.order', ['token' => request()->route('token')])),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({})
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to create payment order.');
            }

            const options = {
                key: data.key,
                amount: data.amount,
                currency: data.currency,
                name: data.name,
                description: data.description,
                order_id: data.razorpay_order_id,

                prefill: {
                    name: @json($checkout->customer->name),
                    contact: @json($checkout->customer->mobile),
                    email: @json($checkout->customer->email ?? '')
                },

                theme: {
                    color: '#15803d'
                },

                modal: {
                    ondismiss: function () {
                        payButton.disabled = false;
                        payButton.textContent = 'Pay ₹{{ number_format($checkout->total_amount, 2) }}';
                    }
                },

                handler: async function (paymentResponse) {

                    payButton.textContent = 'Verifying payment...';
                    payButton.disabled = true;

                    try {
                        const verifyResponse = await fetch(
                            @json(route('checkout.payment.razorpay.verify', ['token' => request()->route('token')])),
                            {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    local_payment_id: data.payment_id,
                                    razorpay_payment_id: paymentResponse.razorpay_payment_id,
                                    razorpay_order_id: paymentResponse.razorpay_order_id,
                                    razorpay_signature: paymentResponse.razorpay_signature
                                })
                            }
                        );

                        const result = await verifyResponse.json();

                        if (!verifyResponse.ok || !result.success) {
                            throw new Error(result.message || 'Payment verification failed.');
                        }

                        if (result.redirect_url) {
                            window.location.href = result.redirect_url;
                            return;
                        }

                        throw new Error('Payment verified, but redirect URL was not returned.');

                    } catch (error) {
                        console.error(error);

                        message.textContent = error.message;
                        message.className = 'mt-3 text-center text-sm text-red-600';

                        payButton.disabled = false;
                        payButton.textContent = 'Retry Verification';
                    }
                }
            };

            const razorpay = new Razorpay(options);

            razorpay.on('payment.failed', function (response) {
                message.textContent =
                    response.error.description || 'Payment failed. Please try again.';

                message.className = 'mt-3 text-center text-sm text-red-600';

                payButton.disabled = false;
                payButton.textContent = 'Pay ₹{{ number_format($checkout->total_amount, 2) }}';
            });

            razorpay.open();

        } catch (error) {
            console.error(error);

            message.textContent = error.message || 'Something went wrong.';
            message.className = 'mt-3 text-center text-sm text-red-600';

            payButton.disabled = false;
            payButton.textContent = 'Pay ₹{{ number_format($checkout->total_amount, 2) }}';
        }
    });
});
</script>

</body>
</html>
