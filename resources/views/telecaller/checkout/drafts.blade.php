
@extends('telecaller.layouts.app')

@section('content')

<div class="w-full space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Checkout Drafts
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                View and manage shared customer checkout drafts.
            </p>
        </div>

        <a href="{{ route('telecaller.customers.index') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            <i class="fas fa-users mr-2"></i>
            Customers
        </a>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- DRAFT TABLE CARD --}}
    <div class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="border-b border-gray-200 px-6 py-5">
            <h3 class="text-base font-semibold text-gray-800">
                Saved Drafts
            </h3>
        </div>

        @if($drafts->isEmpty())

            {{-- EMPTY STATE --}}
            <div class="flex flex-col items-center justify-center px-6 py-14 text-center">

                <i class="fas fa-folder-open mb-4 text-4xl text-gray-300"></i>

                <h3 class="font-semibold text-gray-700">
                    No checkout drafts found
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Saved customer checkout drafts will appear here.
                </p>

            </div>

        @else

            {{-- TABLE WRAPPER --}}
            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[1100px] table-fixed border-collapse">

                  <colgroup>
    <col style="width: 7%">
    <col style="width: 12%">
    <col style="width: 14%">
    <col style="width: 14%">
    <col style="width: 9%">
    <col style="width: 9%">
    <col style="width: 9%">
    <col style="width: 15%">
    <col style="width: 11%">
</colgroup>

                    {{-- TABLE HEADER --}}
                    <thead class="bg-gray-50">

                        <tr class="border-b border-gray-200">

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Checkout
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Customer
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Products
                            </th>

                            <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Subtotal
                            </th>

                            <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Discount
                            </th>

                            <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Total
                            </th>

                            <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Last Updated
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
    Created By
</th>

                            <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Action
                            </th>

                        </tr>

                    </thead>

                    {{-- TABLE BODY --}}
                    <tbody class="divide-y divide-gray-100 bg-white">

                        @foreach($drafts as $draft)

                            <tr class="transition hover:bg-gray-50">

                                {{-- CHECKOUT --}}
                                <td class="px-5 py-5 align-middle">

                                    <span class="font-semibold text-gray-800">
                                        #{{ $draft->id }}
                                    </span>

                                    <span class="mt-1 block text-xs text-gray-500">
                                        {{ ucfirst($draft->status) }}
                                    </span>

                                </td>

                                {{-- CUSTOMER --}}
                                <td class="px-5 py-5 align-middle">

                                    <p class="break-words font-semibold text-gray-800">
                                        {{ $draft->customer?->name ?? 'Customer unavailable' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $draft->customer?->mobile ?? '' }}
                                    </p>

                                </td>

                                {{-- PRODUCTS --}}
                                <td class="px-5 py-5 align-middle">

                                    <p class="font-semibold text-gray-800">
                                        {{ $draft->items->count() }} items
                                    </p>

                                    <div class="mt-2 space-y-1">

                                        @foreach($draft->items->take(2) as $item)

                                            <p class="break-words text-xs text-gray-500">
                                                {{ $item->product_name }}

                                                @if($item->variant_name)
                                                    - {{ $item->variant_name }}
                                                @endif

                                                ({{ $item->quantity }})
                                            </p>

                                        @endforeach

                                        @if($draft->items->count() > 2)

                                            <p class="text-xs font-medium text-indigo-600">
                                                +{{ $draft->items->count() - 2 }} more
                                            </p>

                                        @endif

                                    </div>

                                </td>

                                {{-- SUBTOTAL --}}
                                <td class="whitespace-nowrap px-4 py-5 text-right align-middle text-sm text-gray-700">
                                    ₹{{ number_format($draft->subtotal, 2) }}
                                </td>

                                {{-- DISCOUNT --}}
                                <td class="whitespace-nowrap px-4 py-5 text-right align-middle text-sm text-red-600">
                                    -₹{{ number_format($draft->discount, 2) }}
                                </td>

                                {{-- TOTAL --}}
                                <td class="whitespace-nowrap px-4 py-5 text-right align-middle text-sm font-bold text-gray-800">
                                    ₹{{ number_format($draft->total_amount, 2) }}
                                </td>

                                {{-- LAST UPDATED --}}
                                <td class="whitespace-nowrap px-4 py-5 align-middle text-sm text-gray-500">
                                    {{ $draft->updated_at?->format('d M Y, h:i A') }}
                                </td>

                                {{-- CREATED BY --}}
<td class="px-5 py-5 align-middle">
    <p class="font-semibold text-gray-800">
        {{ $draft->telecaller?->name ?? 'Unknown' }}
    </p>
    <p class="mt-1 text-xs text-gray-500">
        Original Creator
    </p>
</td>

                                {{-- ACTION --}}
                                <td class="px-4 py-5 text-center align-middle">

                                    <a href="{{ route('telecaller.checkout.drafts.edit', $draft->id) }}"
                                       class="inline-flex items-center justify-center whitespace-nowrap rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                                        <i class="fas fa-edit mr-2"></i>
                                        Edit Draft

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($drafts->hasPages())

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-5 py-4">

                    <p class="text-sm text-gray-500">
                        Showing {{ $drafts->firstItem() }} to
                        {{ $drafts->lastItem() }} of
                        {{ $drafts->total() }} drafts
                    </p>

                    <div>
                        {{ $drafts->links() }}
                    </div>

                </div>

            @endif

        @endif

    </div>

</div>

@endsection
