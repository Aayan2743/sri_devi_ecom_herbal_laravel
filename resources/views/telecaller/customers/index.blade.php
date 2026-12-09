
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

       
<div class="p-4 border-b flex flex-wrap items-center justify-between gap-3">

    <h3 class="font-bold text-gray-800">All Customers</h3>

    <div class="flex items-center gap-3">

        <span class="text-xs text-gray-500">
            {{ $customers->total() }} records
        </span>

        <button type="button"
                onclick="openCustomerCallModal()"
                class="px-3 py-2 bg-green-700 hover:bg-green-800 text-white rounded-lg text-xs font-medium">
            <i class="fas fa-plus mr-1"></i>
            New Call / Customer
        </button>

    </div>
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
    <div class="flex items-center justify-center gap-2">

        <a href="{{ route('telecaller.customers.show', $customer->id) }}"
           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md">
            <i class="fas fa-eye"></i>
            View Details
        </a>

        <button type="button"
                onclick="openCustomerCallModal(
                    {{ $customer->id }},
                    @js($customer->name),
                    @js($customer->mobile)
                )"
                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-md">
            <i class="fas fa-phone"></i>
            Log Call
        </button>

    </div>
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





{{-- =========================================================
     CUSTOMER CALL REGISTER MODAL
========================================================= --}}

<div id="customerCallModal"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white w-full max-w-2xl rounded-xl shadow-xl max-h-[90vh] overflow-y-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between p-5 border-b">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Customer Call Register
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Find or register a customer and record the call.
                </p>
            </div>

            <button type="button"
                    onclick="closeCustomerCallModal()"
                    class="text-gray-500 hover:text-red-600 text-2xl">
                &times;
            </button>
        </div>

        <div class="p-5 space-y-5">

            {{-- Message --}}
            <div id="callMessage"
                 class="hidden rounded-lg p-3 text-sm"></div>

            {{-- STEP 1: Customer Lookup --}}
            <div class="border rounded-lg p-4 space-y-3">

                <h3 class="font-semibold text-gray-800">
                    1. Customer Details
                </h3>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Mobile Number *
                    </label>

                    <div class="flex gap-2">
                        <input type="text"
                               id="call_mobile"
                               maxlength="20"
                               placeholder="Enter customer mobile number"
                               class="w-full rounded-lg border-gray-300 text-sm">

                        <button type="button"
                                onclick="lookupCustomer()"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm whitespace-nowrap">
                            Search
                        </button>
                    </div>
                </div>

                {{-- Existing customer --}}
                <div id="existingCustomerBox"
                     class="hidden bg-green-50 border border-green-200 rounded-lg p-3">

                    <p class="text-sm font-semibold text-green-700">
                        Customer Found
                    </p>

                    <p id="existingCustomerName"
                       class="text-sm text-gray-800 mt-1"></p>

                    <p id="existingCustomerMobile"
                       class="text-xs text-gray-600"></p>

                    <button type="button"
                            onclick="confirmExistingCustomer()"
                            class="mt-3 px-4 py-2 bg-green-700 text-white rounded-lg text-sm">
                        Select Customer
                    </button>
                </div>

                {{-- New customer registration --}}
                <div id="newCustomerBox"
                     class="hidden border-t pt-4 space-y-3">

                    <p class="text-sm font-semibold text-orange-700">
                        Customer not found. Register new customer.
                    </p>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Customer Name *
                        </label>

                        <input type="text"
                               id="new_customer_name"
                               placeholder="Enter customer name"
                               class="w-full rounded-lg border-gray-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Email (Optional)
                        </label>

                        <input type="email"
                               id="new_customer_email"
                               placeholder="Enter email address"
                               class="w-full rounded-lg border-gray-300 text-sm">
                    </div>

                    <button type="button"
                            onclick="registerNewCustomer()"
                            id="registerCustomerBtn"
                            class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-sm">
                        Register Customer
                    </button>
                </div>

                {{-- Selected customer --}}
                <div id="selectedCustomerBox"
                     class="hidden bg-blue-50 border border-blue-200 rounded-lg p-3">

                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs text-blue-600 font-semibold">
                                SELECTED CUSTOMER
                            </p>

                            <p id="selectedCustomerName"
                               class="font-semibold text-gray-800"></p>

                            <p id="selectedCustomerMobile"
                               class="text-xs text-gray-600"></p>
                        </div>

                        <button type="button"
                                onclick="clearSelectedCustomer()"
                                class="text-xs text-red-600 underline">
                            Change
                        </button>
                    </div>
                </div>

                <input type="hidden" id="call_customer_id">

            </div>

            {{-- STEP 2: Call Information --}}
            <div class="border rounded-lg p-4 space-y-4">

                <h3 class="font-semibold text-gray-800">
                    2. Call Information
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Call Type *
                        </label>

                        <select id="call_type"
                                class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="outgoing">Outgoing</option>
                            <option value="incoming">Incoming</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Call Status *
                        </label>

                        <select id="call_status"
                                class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="connected">Connected</option>
                            <option value="busy">Busy</option>
                            <option value="no_answer">No Answer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Lead Source *
                        </label>

                        <select id="lead_source"
                                class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="cart">Cart</option>
                            <option value="wishlist">Wishlist</option>
                            <option value="website_enquiry">Website Enquiry</option>
                            <option value="existing_customer">Existing Customer</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Call Outcome *
                        </label>

                        <select id="call_outcome"
                                onchange="toggleFollowupField()"
                                class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="interested">Interested</option>
                            <option value="follow_up">Follow Up</option>
                            <option value="not_interested">Not Interested</option>
                            <option value="order_ready">Order Ready</option>
                        </select>
                    </div>

                </div>

                {{-- Follow-up --}}
                <div id="followupField" class="hidden">

                    <label class="block text-sm font-medium mb-1">
                        Next Follow-up Date & Time *
                    </label>

                    <input type="datetime-local"
                           id="next_followup_at"
                           class="w-full rounded-lg border-gray-300 text-sm">

                    <p class="text-xs text-gray-500 mt-1">
                        Select when the telecaller should contact the customer again.
                    </p>
                </div>

                {{-- Remarks --}}
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Call Remarks
                    </label>

                    <textarea id="call_remarks"
                              rows="3"
                              maxlength="5000"
                              placeholder="Enter customer discussion details..."
                              class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3">

                <button type="button"
                        onclick="closeCustomerCallModal()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">
                    Cancel
                </button>

                <button type="button"
                        onclick="saveCustomerCall()"
                        id="saveCallBtn"
                        class="px-5 py-2 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-semibold">
                    Save Call Record
                </button>

            </div>

        </div>
    </div>
</div>


{{-- =========================================================
     CUSTOMER CALL REGISTER JAVASCRIPT
========================================================= --}}

<script>
const callCsrfToken = '{{ csrf_token() }}';

let foundCustomer = null;

function showCallMessage(message, type = 'error') {
    const box = document.getElementById('callMessage');

    box.textContent = message;
    box.classList.remove('hidden', 'bg-red-100', 'text-red-700',
                         'bg-green-100', 'text-green-700');

    if (type === 'success') {
        box.classList.add('bg-green-100', 'text-green-700');
    } else {
        box.classList.add('bg-red-100', 'text-red-700');
    }
}

function clearCallMessage() {
    const box = document.getElementById('callMessage');
    box.classList.add('hidden');
    box.textContent = '';
}

function openCustomerCallModal(id = null, name = '', mobile = '') {

    resetCallForm();

    document.getElementById('customerCallModal')
        .classList.remove('hidden');

    document.getElementById('customerCallModal')
        .classList.add('flex');

    if (id) {
        selectCustomer({
            id: id,
            name: name,
            mobile: mobile
        });
    }
}

function closeCustomerCallModal() {
    document.getElementById('customerCallModal')
        .classList.add('hidden');

    document.getElementById('customerCallModal')
        .classList.remove('flex');

    resetCallForm();
}

function resetCallForm() {

    document.getElementById('call_mobile').value = '';
    document.getElementById('call_customer_id').value = '';

    document.getElementById('new_customer_name').value = '';
    document.getElementById('new_customer_email').value = '';

    document.getElementById('call_type').value = 'outgoing';
    document.getElementById('call_status').value = 'connected';
    document.getElementById('lead_source').value = 'manual';
    document.getElementById('call_outcome').value = 'interested';

    document.getElementById('call_remarks').value = '';
    document.getElementById('next_followup_at').value = '';

    document.getElementById('existingCustomerBox').classList.add('hidden');
    document.getElementById('newCustomerBox').classList.add('hidden');
    document.getElementById('selectedCustomerBox').classList.add('hidden');

    document.getElementById('followupField').classList.add('hidden');

    foundCustomer = null;
    clearCallMessage();
}

function selectCustomer(customer) {

    document.getElementById('call_customer_id').value = customer.id;

    document.getElementById('selectedCustomerName').textContent =
        customer.name || '';

    document.getElementById('selectedCustomerMobile').textContent =
        customer.mobile || '';

    document.getElementById('selectedCustomerBox').classList.remove('hidden');

    document.getElementById('existingCustomerBox').classList.add('hidden');
    document.getElementById('newCustomerBox').classList.add('hidden');

    clearCallMessage();
}

function confirmExistingCustomer() {
    if (foundCustomer) {
        selectCustomer(foundCustomer);
    }
}

function clearSelectedCustomer() {

    document.getElementById('call_customer_id').value = '';

    document.getElementById('selectedCustomerBox').classList.add('hidden');

    document.getElementById('call_mobile').value = '';
    document.getElementById('call_mobile').focus();

    foundCustomer = null;
}

async function lookupCustomer() {

    clearCallMessage();

    const mobile = document.getElementById('call_mobile').value.trim();

    if (!mobile) {
        showCallMessage('Please enter a mobile number.');
        return;
    }

    try {

        const response = await fetch(
            '{{ route("telecaller.customers.lookup") }}',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': callCsrfToken
                },
                body: JSON.stringify({ mobile: mobile })
            }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Unable to search customer.');
        }

        if (data.found && data.customer) {

            foundCustomer = data.customer;

            document.getElementById('existingCustomerName').textContent =
                data.customer.name || '';

            document.getElementById('existingCustomerMobile').textContent =
                data.customer.mobile || '';

            document.getElementById('existingCustomerBox')
                .classList.remove('hidden');

            document.getElementById('newCustomerBox')
                .classList.add('hidden');

        } else {

            foundCustomer = null;

            document.getElementById('existingCustomerBox')
                .classList.add('hidden');

            document.getElementById('newCustomerBox')
                .classList.remove('hidden');

            showCallMessage('Customer not found. Please register the customer.', 'success');
        }

    } catch (error) {
        showCallMessage(error.message);
    }
}

async function registerNewCustomer() {

    clearCallMessage();

    const name = document.getElementById('new_customer_name').value.trim();
    const mobile = document.getElementById('call_mobile').value.trim();
    const email = document.getElementById('new_customer_email').value.trim();

    if (!name || !mobile) {
        showCallMessage('Customer name and mobile number are required.');
        return;
    }

    const button = document.getElementById('registerCustomerBtn');

    button.disabled = true;
    button.textContent = 'Registering...';

    try {

        const response = await fetch(
            '{{ route("telecaller.customers.register") }}',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': callCsrfToken
                },
                body: JSON.stringify({
                    name: name,
                    mobile: mobile,
                    email: email || null
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {
            const validationMessage = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : data.message;

            throw new Error(validationMessage || 'Customer registration failed.');
        }

        if (!data.customer) {
            throw new Error('Customer was registered, but customer details were not returned.');
        }

        selectCustomer(data.customer);

        showCallMessage('Customer registered successfully.', 'success');

    } catch (error) {
        showCallMessage(error.message);
    } finally {
        button.disabled = false;
        button.textContent = 'Register Customer';
    }
}

function toggleFollowupField() {

    const outcome = document.getElementById('call_outcome').value;

    const field = document.getElementById('followupField');

    if (outcome === 'follow_up') {
        field.classList.remove('hidden');
        document.getElementById('next_followup_at').required = true;
    } else {
        field.classList.add('hidden');
        document.getElementById('next_followup_at').required = false;
        document.getElementById('next_followup_at').value = '';
    }
}

async function saveCustomerCall() {

    clearCallMessage();

    const customerId = document.getElementById('call_customer_id').value;

    if (!customerId) {
        showCallMessage('Please search and select a customer first.');
        return;
    }

    const outcome = document.getElementById('call_outcome').value;
    const followup = document.getElementById('next_followup_at').value;

    if (outcome === 'follow_up' && !followup) {
        showCallMessage('Please select the next follow-up date and time.');
        return;
    }

    const button = document.getElementById('saveCallBtn');

    button.disabled = true;
    button.textContent = 'Saving...';

    try {

        const response = await fetch(
            '{{ route("telecaller.customers.call-log.store") }}',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': callCsrfToken
                },
                body: JSON.stringify({
                    customer_id: customerId,
                    call_type: document.getElementById('call_type').value,
                    call_status: document.getElementById('call_status').value,
                    lead_source: document.getElementById('lead_source').value,
                    call_outcome: outcome,
                    remarks: document.getElementById('call_remarks').value,
                    next_followup_at: followup || null
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {

            const validationMessage = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : data.message;

            throw new Error(validationMessage || 'Unable to save call record.');
        }

        showCallMessage(
            data.message || 'Call record saved successfully.',
            'success'
        );

        button.textContent = 'Saved Successfully';

        setTimeout(() => {
            closeCustomerCallModal();
            window.location.reload();
        }, 1000);

    } catch (error) {

        showCallMessage(error.message);

    } finally {

        button.disabled = false;

        if (button.textContent !== 'Saved Successfully') {
            button.textContent = 'Save Call Record';
        }
    }
}
</script>


@endsection
