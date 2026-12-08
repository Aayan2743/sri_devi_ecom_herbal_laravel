
@extends('telecaller.layouts.app')

@section('title', 'All Customers')
@section('page-heading', 'All Customers')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            Customer Management
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            View customers, orders and customer activity.
        </p>
    </div>

    {{-- Customer Statistics --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-2.5 mb-4">

        <div class="bg-white border border-gray-200 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-users"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-500">Total Customers</p>
                <h3 class="text-lg font-bold text-gray-800 leading-tight">
                    {{ number_format($totalCustomers) }}
                </h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-green-50 text-green-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-500">Active Customers</p>
                <h3 class="text-lg font-bold text-green-600 leading-tight">
                    {{ number_format($activeCustomers) }}
                </h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-red-50 text-red-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-500">Inactive Customers</p>
                <h3 class="text-lg font-bold text-red-600 leading-tight">
                    {{ number_format($inactiveCustomers) }}
                </h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-500">New This Month</p>
                <h3 class="text-lg font-bold text-indigo-600 leading-tight">
                    {{ number_format($newCustomers) }}
                </h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg px-3 py-2.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-500">With Orders</p>
                <h3 class="text-lg font-bold text-purple-600 leading-tight">
                    {{ number_format($customersWithOrders) }}
                </h3>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="bg-white rounded-xl border p-4">

        <form method="GET"
              action="{{ route('telecaller.customers.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Search Customer
                </label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Name, email or mobile..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Account Status
                </label>

                <select name="status"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">All Statuses</option>
                    <option value="active" @selected($status === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected($status === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Order Activity
                </label>

                <select name="order_activity"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">All Customers</option>
                    <option value="with_orders" @selected($orderActivity === 'with_orders')>
                        With Orders
                    </option>
                    <option value="without_orders" @selected($orderActivity === 'without_orders')>
                        Without Orders
                    </option>
                </select>
            </div>

            <div class="md:col-span-4 flex flex-wrap gap-2">

                <button type="submit"
                        class="px-5 py-2 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-medium">
                    Search
                </button>

                <a href="{{ route('telecaller.customers.index') }}"
                   class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- Customer Table --}}
    <div class="bg-white rounded-xl border overflow-hidden">

        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="font-bold text-gray-800">All Customers</h3>

            <span class="text-xs text-gray-500">
                {{ $customers->total() }} records
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm whitespace-nowrap">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-3">Customer</th>
                        <th class="text-left px-4 py-3">Contact</th>
                        <th class="text-center px-4 py-3">Orders</th>
                        <th class="px-4 py-3 text-center">Cart Items</th>
<th class="px-4 py-3 text-center">Wishlist Items</th>
                        <th class="text-right px-4 py-3">Paid Amount</th>
                        <th class="text-center px-4 py-3">Status</th>
                        <th class="text-left px-4 py-3">Registered</th>
                        <th class="text-center px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($customers as $customer)

                        <tr class="hover:bg-gray-50">

                            {{-- Customer --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">

                                    @if($customer->profile_image)
                                        <img src="{{ asset('storage/'.$customer->profile_image) }}"
                                             alt="{{ $customer->name }}"
                                             class="w-10 h-10 rounded-full object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $customer->name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            ID: {{ $customer->id }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Contact --}}
                            <td class="px-4 py-3">
                                <p>{{ $customer->email ?? '—' }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $customer->mobile ?? '—' }}
                                </p>
                            </td>

                            {{-- Orders --}}
                            <td class="px-4 py-3 text-center font-semibold">
                                {{ $customer->orders_count }}
                            </td>
                             {{-- Cart items count --}}

                            <td class="px-4 py-3 text-center">
    <span class="inline-flex items-center justify-center min-w-8 px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
        {{ $customer->cart_items_count ?? 0 }}
    </span>
</td>
  {{-- Wishlist items count --}}
<td class="px-4 py-3 text-center">
    <span class="inline-flex items-center justify-center min-w-8 px-2 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">
        {{ $customer->wishlist_items_count ?? 0 }}
    </span>
</td>

                            {{-- Paid Amount --}}
                            <td class="px-4 py-3 text-right font-semibold">
                                ₹{{ number_format((float) ($customer->total_spent ?? 0), 2) }}
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3 text-center">
                                @if($customer->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Registration --}}
                            <td class="px-4 py-3 text-gray-600">
                                {{ $customer->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            {{-- Action --}}
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('telecaller.customers.show', $customer->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md">
                                    <i class="fas fa-eye"></i>
                                    View Details
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <p class="font-semibold text-gray-700">
                                    No customers found
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="p-4 border-t">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
