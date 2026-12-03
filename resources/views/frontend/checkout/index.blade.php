
@extends('layouts.frontend')

@section('title', 'Checkout - Sri Devi Herbals')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold text-[#23452F] mb-8">
        Checkout
    </h1>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <form action="{{ route('checkout.place-order') }}" method="POST" class="contents">
         @csrf
        {{-- Customer Details --}}
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white border rounded-xl p-6">
                <h2 class="text-xl font-semibold mb-5">
                    Customer Details
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Full Name</label>
                        <input type="text"
                               value="{{ $customer->name }}"
                               readonly
                               class="w-full border rounded-lg px-4 py-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email"
                               value="{{ $customer->email }}"
                               readonly
                               class="w-full border rounded-lg px-4 py-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Mobile Number</label>
                        <input type="text"
                               value="{{ $customer->mobile }}"
                               readonly
                               class="w-full border rounded-lg px-4 py-3 bg-gray-50">
                    </div>
                </div>
            </div>

          
{{-- Delivery Address --}}
<div class="bg-white border rounded-xl p-6">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-semibold">
            Select Delivery Address
        </h2>

        <a href="{{ route('customer.addresses.index') }}"
           class="text-sm text-green-700 font-semibold hover:underline">
            + Manage Addresses
        </a>
    </div>

    @if($addresses->count() > 0)

        <div class="space-y-4">

            @foreach($addresses as $address)

                <label class="flex gap-3 border rounded-xl p-4 cursor-pointer hover:border-green-600">

                    <input
                        type="radio"
                        name="selected_address_id"
                        value="{{ $address->id }}"
                        class="mt-1"
                        {{ $address->is_default ? 'checked' : '' }}
                    >

                    <div class="flex-1">

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold">
                                {{ $address->name }}
                            </span>

                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">
                                {{ ucfirst($address->address_type) }}
                            </span>

                            @if($address->is_default)
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                                    Default
                                </span>
                            @endif
                        </div>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $address->address_line1 }},
                            {{ $address->address_line2 ? $address->address_line2 . ', ' : '' }}
                            {{ $address->landmark ? $address->landmark . ', ' : '' }}
                            {{ $address->city }},
                            {{ $address->state }} -
                            {{ $address->pincode }},
                            {{ $address->country }}
                        </p>

                        <p class="text-sm text-gray-600 mt-1">
                            Mobile: {{ $address->mobile }}
                        </p>

                    </div>

                </label>

            @endforeach

        </div>

    @else

        <div class="text-center py-8 bg-gray-50 rounded-lg">
            <p class="text-gray-600 mb-4">
                You haven't added any delivery addresses.
            </p>

            <a href="{{ route('customer.addresses.index') }}"
               class="inline-block bg-[#24583B] text-white px-5 py-3 rounded-lg">
                Add Delivery Address
            </a>
        </div>

    @endif

</div>


            {{-- Payment Methods --}}
            <div class="bg-white border rounded-xl p-6">
                <h2 class="text-xl font-semibold mb-5">
                    Select Payment Method
                </h2>

                <div class="space-y-4">

                    <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="razorpay">
                        <span class="font-medium">Razorpay</span>
                    </label>

                    <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="payu">
                        <span class="font-medium">PayU</span>
                    </label>

                    <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="phonepe">
                        <span class="font-medium">PhonePe</span>
                    </label>

                    <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="cod">
                        <span class="font-medium">Cash on Delivery</span>
                    </label>

                </div>
            </div>

        </div>

        {{-- Order Summary --}}
        <div>
            <div class="bg-gray-50 border rounded-xl p-6 sticky top-5">

                <h2 class="text-xl font-semibold mb-5">
                    Order Summary
                </h2>

                {{-- Coupon Section --}}
<div class="border rounded-lg p-4 mb-5 bg-white">

    <h3 class="font-semibold text-gray-800 mb-3">
        Apply Coupon
    </h3>

    @if($appliedCoupon)
        <div class="bg-green-50 border border-green-200 rounded-lg p-3">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-semibold text-green-700">
                        {{ $appliedCoupon['code'] }}
                    </p>
                    <p class="text-sm text-green-600">
                        You saved ₹{{ number_format($discount, 2) }}
                    </p>
                </div>

                <button type="submit"
                        formmethod="POST"
                        formaction="{{ route('checkout.remove-coupon') }}"
                        class="text-red-600 text-sm font-semibold">
                  
                    Remove
                </button>
            </div>
        </div>
    @else
        <div class="flex gap-2">
            <input type="text"
                   name="coupon_code"
                   placeholder="Enter coupon code"
                   class="min-w-0 flex-1 border rounded-lg px-3 py-2 uppercase">

            <button type="submit"
                    formmethod="POST"
                    formaction="{{ route('checkout.apply-coupon') }}"
                    class="bg-[#24583B] text-white px-4 py-2 rounded-lg">
                Apply
            </button>
        </div>
    @endif

</div>

                @foreach($cart as $item)
                    <div class="flex justify-between gap-4 mb-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item['name'] }}</p>

                            @if(!empty($item['variant_name']))
                                <p class="text-gray-500">{{ $item['variant_name'] }}</p>
                            @endif

                            <p class="text-gray-500">Qty: {{ $item['quantity'] }}</p>
                        </div>

                        <p class="font-semibold whitespace-nowrap">
                            ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                        </p>
                    </div>
                @endforeach

               {{-- Subtotal --}}
<div class="border-t pt-4 mt-4 flex justify-between font-semibold">
    <span>Subtotal</span>
    <span>₹{{ number_format($subtotal, 2) }}</span>
</div>

{{-- Coupon Discount --}}
@if($discount > 0)
    <div class="flex justify-between mt-3 text-green-700 font-semibold">
        <span>Coupon Discount</span>
        <span>- ₹{{ number_format($discount, 2) }}</span>
    </div>
@endif

{{-- Shipping --}}
<div class="flex justify-between mt-3 text-gray-600">
    <span>Shipping</span>
    <span>₹0.00</span>
</div>

{{-- Final Total --}}
<div class="border-t mt-4 pt-4 flex justify-between font-bold text-xl text-[#23452F]">
    <span>Total Amount</span>
    <span>₹{{ number_format($total, 2) }}</span>
</div>

                <p class="text-xs text-gray-500 mt-4">
                    Shipping charges and final payable amount will be calculated before order confirmation.
                </p>

                <button type="submit"
        class="w-full mt-6 bg-[#24583B] hover:bg-[#1B432C] text-white font-semibold py-3 rounded-lg">
    Place Order
</button>

            </div>
        </div>
        </form>

    </div>

</div>

@endsection
