
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Coupon Management
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage discount coupons and promotional offers.
            </p>
        </div>

       <div class="flex gap-3">
    <a href="{{ route('admin.coupon-usages.index') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        Usage History
    </a>

    <a href="{{ route('admin.coupons.create') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        + Create Coupon
    </a>
</div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <form method="GET"
              action="{{ route('admin.coupons.index') }}"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search coupon name or code"
                   class="rounded-lg border border-gray-300 px-4 py-3">

            <select name="discount_type"
                    class="rounded-lg border border-gray-300 px-4 py-3">
                <option value="">All Discount Types</option>
                <option value="percentage" @selected(request('discount_type') === 'percentage')>
                    Percentage
                </option>
                <option value="fixed" @selected(request('discount_type') === 'fixed')>
                    Fixed Amount
                </option>
            </select>

            <select name="status"
                    class="rounded-lg border border-gray-300 px-4 py-3">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                    Search
                </button>

                <a href="{{ route('admin.coupons.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Coupon Table --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[1100px] text-left text-sm">

            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Coupon Name</th>
                    <th class="px-5 py-4">Coupon Code</th>
                    <th class="px-5 py-4">Discount</th>
                    <th class="px-5 py-4">Minimum Order</th>
                    <th class="px-5 py-4">Usage</th>
                    <th class="px-5 py-4">Expiry Date</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($coupons as $coupon)

                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4">
                            {{ $coupons->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ $coupon->name }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded bg-gray-100 px-3 py-1 font-mono text-xs">
                                {{ $coupon->code }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            @if($coupon->discount_type === 'percentage')
                                {{ number_format((float) $coupon->discount_value, 2) }}%
                            @else
                                ₹{{ number_format((float) $coupon->discount_value, 2) }}
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            ₹{{ number_format((float) $coupon->minimum_order_amount, 2) }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $coupon->used_count }}
                            /
                            {{ $coupon->usage_limit ?? 'Unlimited' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $coupon->expires_at?->format('d M Y') ?? 'No Expiry' }}
                        </td>

                        <td class="px-5 py-4">
                            @if($coupon->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                       <td class="px-5 py-4">
    <div class="flex items-center gap-2">

        <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
           class="rounded-lg bg-blue-100 px-4 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-200">
            Edit
        </a>

        <form action="{{ route('admin.coupons.toggle-status', $coupon->id) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <button type="submit"
                    class="px-3 py-2 rounded-lg text-xs font-semibold text-white
                    {{ $coupon->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}">
                {{ $coupon->is_active ? 'Deactivate' : 'Activate' }}
            </button>
        </form>


        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this coupon?')">
    @csrf
    @method('DELETE')

    <button type="submit"
            class="px-3 py-2 rounded-lg text-xs font-semibold text-white bg-red-600 hover:bg-red-700">
        Delete
    </button>
</form>

    </div>
</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            class="px-5 py-12 text-center text-gray-500">
                            No coupons found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $coupons->links() }}
    </div>

</div>
@endsection
