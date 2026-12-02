
@extends('layouts.frontend')

@section('title', 'Razorpay Payment - Sri Devi Herbals')

@section('content')

<div class="max-w-xl mx-auto px-4 py-16">

    <div class="bg-white border rounded-2xl shadow-sm p-8 text-center">

        <div class="text-3xl font-bold text-[#24583B] mb-6">
            Sri Devi Herbals
        </div>

        <h1 class="text-2xl font-bold text-gray-800">
            Complete Your Payment
        </h1>

        <p class="text-gray-500 mt-2">
            Order Number: {{ $order->order_number }}
        </p>

        <div class="bg-gray-50 rounded-xl p-5 mt-6">

            <p class="text-gray-500 text-sm">Total Amount</p>

            <h2 class="text-3xl font-bold text-[#24583B] mt-2">
                ₹{{ number_format($order->total_amount, 2) }}
            </h2>

        </div>

        <button
            type="button"
            id="payNowButton"
            class="w-full mt-8 bg-[#24583B] hover:bg-[#1B432C] text-white font-semibold py-4 rounded-xl">

            Pay ₹{{ number_format($order->total_amount, 2) }} Now

        </button>

        <p class="text-xs text-gray-500 mt-5">
            Secure payment powered by Razorpay.
        </p>

        <div id="paymentMessage"
             class="hidden mt-5 p-3 rounded-lg text-sm">
        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const payButton = document.getElementById('payNowButton');
    const message = document.getElementById('paymentMessage');

    payButton.addEventListener('click', async function () {

        payButton.disabled = true;
        payButton.textContent = 'Connecting to Razorpay...';

        message.classList.add('hidden');

        try {

            // Create Razorpay order from Laravel
            const response = await fetch(
                @json(route('razorpay.create', $order->order_number)),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to initiate payment.');
            }

            // Razorpay checkout options
            const options = {
                key: data.key,
                amount: data.amount,
                currency: data.currency,
                name: 'Sri Devi Herbals',
                description: 'Order Payment',
                order_id: data.razorpay_order_id,

                prefill: {
                    name: data.name,
                    email: data.email,
                    contact: data.mobile || ''
                },

                theme: {
                    color: '#24583B'
                },

                handler: async function (paymentResponse) {

                    try {

                        const verifyResponse = await fetch(
                            @json(route('razorpay.verify')),
                            {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': @json(csrf_token())
                                },
                                body: JSON.stringify(paymentResponse)
                            }
                        );

                        const verifyData = await verifyResponse.json();

                        if (!verifyResponse.ok || !verifyData.success) {
                            throw new Error(
                                verifyData.message || 'Payment verification failed.'
                            );
                        }

                        window.location.href = verifyData.redirect_url;

                    } catch (error) {

                        showMessage(error.message, true);
                        payButton.disabled = false;
                        payButton.textContent = 'Retry Payment';

                    }
                },

                modal: {
                    ondismiss: function () {
                        payButton.disabled = false;
                        payButton.textContent = 'Retry Payment';
                    }
                }
            };

            const razorpay = new Razorpay(options);

            razorpay.on('payment.failed', function (response) {
                showMessage(
                    response.error.description || 'Payment failed.',
                    true
                );

                payButton.disabled = false;
                payButton.textContent = 'Retry Payment';
            });

            razorpay.open();

        } catch (error) {

            showMessage(error.message, true);

            payButton.disabled = false;
            payButton.textContent = 'Retry Payment';

        }

    });

    function showMessage(text, isError) {

        message.textContent = text;
        message.className = 'mt-5 p-3 rounded-lg text-sm ' +
            (isError
                ? 'bg-red-100 text-red-700'
                : 'bg-green-100 text-green-700');
    }

});
</script>

@endpush
