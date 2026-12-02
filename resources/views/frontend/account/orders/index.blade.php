
@extends('layouts.customer')

@section('customer-content')

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-1 h-7 bg-[#24583B] rounded-full"></span>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#23452F]">
                    My Orders
                </h1>
            </div>

            <p class="text-sm text-gray-500 ml-3">
                View and track all your purchases.
            </p>
        </div>

        <a href="{{ route('customer.profile') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#24583B] text-[#24583B] text-sm font-semibold hover:bg-green-50 transition">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            Back to Dashboard
        </a>

    </div>

    {{-- Orders List --}}
    @if($orders->count() > 0)

        <div class="space-y-5">

            @foreach($orders as $order)

                @php
                    $orderStatusColors = [
                        'pending' => 'bg-yellow-50 text-yellow-700',
                        'confirmed' => 'bg-blue-50 text-blue-700',
                        'processing' => 'bg-indigo-50 text-indigo-700',
                        'shipped' => 'bg-purple-50 text-purple-700',
                        'delivered' => 'bg-green-50 text-green-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                    ];

                    $paymentStatusColors = [
                        'pending' => 'bg-yellow-50 text-yellow-700',
                        'paid' => 'bg-green-50 text-green-700',
                        'failed' => 'bg-red-50 text-red-700',
                        'refunded' => 'bg-gray-100 text-gray-700',
                    ];

                    $orderStatus = strtolower($order->order_status);
                    $paymentStatus = strtolower($order->payment_status);
                @endphp

                <div class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-sm transition">

                    {{-- Order Header --}}
                    <div class="bg-gray-50 px-4 sm:px-6 py-4 border-b border-gray-200">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                            <div>
                                <p class="text-xs text-gray-500 mb-1">
                                    Order Number
                                </p>

                                <h3 class="font-bold text-[#23452F]">
                                    {{ $order->order_number }}
                                </h3>
                            </div>

                            <div class="flex flex-wrap gap-2">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $orderStatusColors[$orderStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $paymentStatusColors[$paymentStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                    Payment: {{ ucfirst($order->payment_status) }}
                                </span>

                            </div>

                        </div>

                    </div>

                    {{-- Order Information --}}
                    <div class="p-4 sm:p-6">

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">

                            <div>
                                <p class="text-xs text-gray-500 mb-1">
                                    Order Date
                                </p>

                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $order->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500 mb-1">
                                    Items
                                </p>

                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $order->items->sum('quantity') }}
                                </p>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">
                                    Total Amount
                                </p>

                                <p class="text-lg font-bold text-[#24583B]">
                                    ₹{{ number_format((float) $order->total_amount, 2) }}
                                </p>
                            </div>

                        </div>

                        {{-- Product Names --}}
                        <div class="mt-5 pt-4 border-t border-gray-100">

                            <p class="text-xs text-gray-500 mb-2">
                                Products
                            </p>

                            <div class="space-y-2">

                                @foreach($order->items as $item)
                                    <div class="flex items-center justify-between gap-3 text-sm">

                                        <span class="text-gray-700">
                                            {{ $item->product_name }}

                                            @if($item->variant_name)
                                                <span class="text-gray-400">
                                                    ({{ $item->variant_name }})
                                                </span>
                                            @endif

                                            <span class="text-gray-400">
                                                × {{ $item->quantity }}
                                            </span>
                                        </span>

                                        <span class="font-medium text-gray-800 whitespace-nowrap">
                                            ₹{{ number_format((float) $item->total, 2) }}
                                        </span>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $orders->links() }}
        </div>

    @else

        {{-- Empty Orders --}}
        <div class="border border-dashed border-gray-300 rounded-xl py-14 px-5 text-center">

            <div class="w-16 h-16 mx-auto rounded-full bg-green-50 text-[#24583B] flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping text-2xl"></i>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mt-5">
                No Orders Yet
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                You haven't placed any orders yet. Start shopping today!
            </p>

            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-lg bg-[#24583B] text-white text-sm font-semibold hover:bg-[#193E29] transition">
                <i class="fa-solid fa-cart-shopping"></i>
                Start Shopping
            </a>

        </div>

    @endif

@endsection
