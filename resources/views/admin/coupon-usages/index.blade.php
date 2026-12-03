
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Coupon Usage History</h1>
            <p class="text-sm text-gray-500 mt-1">
                Track coupon usage, customers and order discounts.
            </p>
        </div>

        <a href="{{ route('admin.coupons.index') }}"
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 text-sm">
            Back to Coupons
        </a>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <form method="GET" action="{{ route('admin.coupon-usages.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search coupon, customer or order..."
                   class="w-full border rounded-lg px-4 py-2">

            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Search
            </button>

            <a href="{{ route('admin.coupon-usages.index') }}"
               class="px-6 py-2 bg-gray-100 rounded-lg text-center hover:bg-gray-200">
                Reset
            </a>
        </form>
    </div>

    {{-- Usage Table --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Coupon</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Order Number</th>
                        <th class="px-5 py-4">Discount Amount</th>
                        <th class="px-5 py-4">Used Date</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Released Date</th>
                        <th class="px-5 py-4">Release Reason</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($usages as $usage)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $usage->coupon?->code ?? 'Coupon unavailable' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $usage->coupon?->name ?? '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800">
                                    {{ $usage->customer?->name ?? 'Customer unavailable' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $usage->customer?->email ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $usage->customer?->mobile ?? '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                {{ $usage->order?->order_number ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-700">
                                ₹{{ number_format((float) $usage->discount_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $usage->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                            {{-- Usage Status --}}
                            <td class="px-5 py-4">
                                @if($usage->released_at)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                        Released
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Used
                                    </span>
                                @endif
                            </td>

                            {{-- Released Date --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $usage->released_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                            {{-- Release Reason --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $usage->release_reason ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                No coupon usage records found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5">
            {{ $usages->links() }}
        </div>

    </div>

</div>
@endsection
