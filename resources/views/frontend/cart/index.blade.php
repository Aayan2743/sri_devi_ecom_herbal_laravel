@extends('layouts.frontend')

@section('title', 'Shopping Cart')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-12">

    <h1 class="text-3xl font-bold text-[#23452F] mb-8">
        Shopping Cart
    </h1>

    @php
        $cart = session()->get('cart', []);
        $subtotal = 0;
    @endphp

    @if(count($cart) > 0)

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

            @foreach($cart as $key => $item)

                @php
                    $itemTotal = $item['price'] * $item['quantity'];
                    $subtotal += $itemTotal;
                @endphp

              <div class="flex flex-col md:flex-row justify-between gap-5 p-5 border-b">

    {{-- Product Image and Details --}}
    <div class="flex items-start gap-4">

        {{-- Product Image --}}
        <div class="w-24 h-24 bg-[#F3F6ED] rounded-xl overflow-hidden shrink-0">

            @if(!empty($item['image']))
                <img
                    src="{{ asset('storage/' . $item['image']) }}"
                    alt="{{ $item['name'] }}"
                    class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-3xl">
                    🌿
                </div>
            @endif

        </div>

        {{-- Product Information --}}
        <div class="flex-1">

            <h3 class="font-semibold text-gray-800 text-base">
                {{ $item['name'] }}
            </h3>

            @if(!empty($item['variant_name']))
                <p class="text-sm text-gray-500 mt-2">
                    Variant: {{ $item['variant_name'] }}
                </p>
            @endif

            <p class="text-sm text-gray-600 mt-2">
                Price: ₹{{ number_format($item['price'], 2) }}
            </p>

            {{-- Quantity Controls --}}
            <div class="flex items-center gap-3 mt-4">

                <button
                    type="button"
                    onclick="updateCartQuantity('{{ $key }}', -1)"
                    class="w-9 h-9 border border-gray-300 rounded-lg hover:bg-gray-100">
                    −
                </button>

                <span id="qty-{{ $key }}"
                      class="font-semibold min-w-[25px] text-center">
                    {{ $item['quantity'] }}
                </span>

                <button
                    type="button"
                    onclick="updateCartQuantity('{{ $key }}', 1)"
                    class="w-9 h-9 border border-gray-300 rounded-lg hover:bg-gray-100">
                    +
                </button>

            </div>

        </div>

    </div>

        {{-- Price and Remove --}}
        <div class="flex flex-row md:flex-col justify-between md:items-end items-center gap-3">

            {{-- Item Total --}}
            <div
                id="item-total-{{ $key }}"
                class="font-bold text-lg text-[#24583B]">
                ₹{{ number_format($itemTotal, 2) }}
            </div>

            {{-- Remove Button --}}
            <form action="{{ route('cart.remove', $key) }}" method="POST">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Are you sure you want to remove this product?')"
                    class="text-sm text-red-600 hover:text-red-800 font-medium">
                    Remove
                </button>
            </form>

        </div>

    </div>

            @endforeach

        </div>

        <div class="mt-6 flex justify-end">

            <div class="w-full md:w-80 bg-gray-50 rounded-xl p-6">

               <div class="flex justify-between font-bold text-lg">
    <span>Subtotal</span>

    <span id="cartSubtotal">
        ₹{{ number_format($subtotal, 2) }}
    </span>
</div>

<div class="mt-6">
    <a href="{{ route('checkout.index') }}"
       class="block w-full text-center bg-[#24583B] hover:bg-[#1B432C] text-white font-semibold py-3 rounded-lg transition">
        Proceed to Checkout
    </a>
</div>

            </div>

        </div>

    @else

        <div class="text-center py-16 bg-gray-50 rounded-xl">
            <h2 class="text-xl font-semibold text-gray-700">
                Your cart is empty
            </h2>

            <p class="text-gray-500 mt-2">
                Add some products to your shopping cart.
            </p>

            <a href="{{ url('/') }}"
               class="inline-block mt-6 bg-[#24583B] text-white px-6 py-3 rounded-lg">
                Continue Shopping
            </a>
        </div>

    @endif

</div>

@endsection


@push('scripts')
<script>
    async function updateCartQuantity(key, change) {

        const quantityElement = document.getElementById('qty-' + key);
        const currentQuantity = parseInt(quantityElement.textContent) || 1;

        const newQuantity = currentQuantity + change;

        if (newQuantity < 1 || newQuantity > 100) {
            return;
        }

        try {
            const response = await fetch(
                `/cart/update/${encodeURIComponent(key)}`,
                {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        quantity: newQuantity
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                alert(data.message || 'Unable to update cart.');
                return;
            }

            // Update quantity
            quantityElement.textContent = newQuantity;

            // Update individual product total
            document.getElementById('item-total-' + key).textContent =
                '₹' + data.item_total;

            // Update cart subtotal
            document.getElementById('cartSubtotal').textContent =
                '₹' + data.subtotal;

            // Update header cart count
            const cartCount = document.getElementById('headerCartCount');

            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }

        } catch (error) {
            console.error(error);
            alert('Something went wrong. Please try again.');
        }
    }
</script>
@endpush