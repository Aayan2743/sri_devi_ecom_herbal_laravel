
@extends('layouts.frontend')

@section('title', 'My Addresses - Sri Devi Herbals')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

    {{-- Page Heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-1 h-7 bg-[#24583B] rounded-full"></span>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#23452F]">
                    My Addresses
                </h1>
            </div>

            <p class="text-sm text-gray-500 ml-3">
                Manage your delivery addresses and choose where your orders arrive.
            </p>
        </div>

        {{-- Navigation Buttons --}}
        <div class="flex flex-wrap items-center gap-3">

            <a href="{{ route('checkout.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#24583B] text-[#24583B] text-sm font-semibold hover:bg-green-50 transition">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Back to Checkout
            </a>

            <a href="{{ route('customer.profile') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#24583B] text-white text-sm font-semibold shadow-sm hover:bg-[#193E29] transition">
                <i class="fa-solid fa-gauge text-xs"></i>
                Dashboard
            </a>

        </div>

    </div>


    {{-- Notifications --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Add Address Form --}}
        <div class="lg:col-span-1">

            <div class="bg-white border rounded-xl p-6">

                <h2 class="text-xl font-semibold mb-5">
                    Add New Address
                </h2>

                <form action="{{ route('customer.addresses.store') }}"
                      method="POST"
                      data-address-form>

                    @csrf

                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Full Name *
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full border rounded-lg p-3">
                        </div>


                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Mobile Number *
                            </label>

                            <input type="text"
                                   name="mobile"
                                   value="{{ old('mobile') }}"
                                   required
                                   maxlength="10"
                                   inputmode="numeric"
                                   class="w-full border rounded-lg p-3">
                        </div>


                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Address Line 1 *
                            </label>

                            <input type="text"
                                   name="address_line1"
                                   value="{{ old('address_line1') }}"
                                   required
                                   class="w-full border rounded-lg p-3">
                        </div>


                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Address Line 2
                            </label>

                            <input type="text"
                                   name="address_line2"
                                   value="{{ old('address_line2') }}"
                                   class="w-full border rounded-lg p-3">
                        </div>


                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Landmark
                            </label>

                            <input type="text"
                                   name="landmark"
                                   value="{{ old('landmark') }}"
                                   class="w-full border rounded-lg p-3">
                        </div>


                        {{-- PIN CODE --}}
                        <div>

                            <label class="block text-sm font-medium mb-1">
                                PIN Code *
                            </label>

                            <input type="text"
                                   name="pincode"
                                   value="{{ old('pincode') }}"
                                   required
                                   maxlength="6"
                                   minlength="6"
                                   pattern="[0-9]{6}"
                                   inputmode="numeric"
                                   autocomplete="postal-code"
                                   placeholder="Enter 6-digit PIN code"
                                   data-address-pincode
                                   class="w-full border rounded-lg p-3">

                            <p data-pincode-message
                               class="text-xs mt-2 min-h-4"></p>

                        </div>


                        {{-- CITY --}}
                        <div>

                            <label class="block text-sm font-medium mb-1">
                                City / District *
                            </label>

                            <input type="text"
                                   name="city"
                                   value="{{ old('city') }}"
                                   required
                                   data-address-city
                                   placeholder="District will be filled automatically"
                                   class="w-full border rounded-lg p-3">

                        </div>


                        {{-- STATE --}}
                        <div>

                            <label class="block text-sm font-medium mb-1">
                                State *
                            </label>

                            <input type="text"
                                   name="state"
                                   value="{{ old('state') }}"
                                   required
                                   data-address-state
                                   placeholder="State will be filled automatically"
                                   class="w-full border rounded-lg p-3">

                        </div>


                        <input type="hidden"
                               name="country"
                               value="India"
                               data-address-country>


                        <div>

                            <label class="block text-sm font-medium mb-1">
                                Address Type *
                            </label>

                            <select name="address_type"
                                    required
                                    class="w-full border rounded-lg p-3">

                                <option value="home">Home</option>
                                <option value="work">Work</option>
                                <option value="other">Other</option>

                            </select>

                        </div>


                        <button type="submit"
                                class="w-full bg-[#24583B] hover:bg-[#1B432C] text-white font-semibold py-3 rounded-lg">
                            Save Address
                        </button>

                    </div>

                </form>

            </div>

        </div>



        {{-- Saved Addresses --}}
        <div class="lg:col-span-2">

            <h2 class="text-xl font-semibold mb-5">
                Saved Addresses
            </h2>


            @forelse($addresses as $address)

                <div class="bg-white border rounded-xl p-5 mb-4">

                    <div class="flex justify-between items-start gap-3">

                        <div>

                            <h3 class="font-semibold text-lg">
                                {{ $address->name }}
                            </h3>

                            <span class="text-xs bg-gray-100 px-3 py-1 rounded-full">
                                {{ ucfirst($address->address_type) }}
                            </span>

                            @if($address->is_default)
                                <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    Default Address
                                </span>
                            @endif

                        </div>

                        <span class="text-sm text-gray-500">
                            {{ $address->mobile }}
                        </span>

                    </div>


                    {{-- Address Details --}}
                    <p class="text-gray-600 text-sm mt-4">

                        {{ $address->address_line1 }},

                        {{ $address->address_line2 ? $address->address_line2 . ', ' : '' }}

                        {{ $address->landmark ? $address->landmark . ', ' : '' }}

                        {{ $address->city }},

                        {{ $address->state }} - {{ $address->pincode }},

                        {{ $address->country }}

                    </p>


                    {{-- Actions --}}
                    <div class="flex flex-wrap gap-4 mt-5">

                        @if(!$address->is_default)

                            <form action="{{ route('customer.addresses.default', $address->id) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="text-green-700 text-sm font-semibold">
                                    Set as Default
                                </button>

                            </form>

                        @endif


                        <button type="button"
                                onclick="document.getElementById('edit-address-{{ $address->id }}').classList.toggle('hidden')"
                                class="text-blue-600 text-sm font-semibold">
                            Edit
                        </button>


                        <form action="{{ route('customer.addresses.destroy', $address->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this address?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 text-sm font-semibold">
                                Delete
                            </button>

                        </form>

                    </div>


                    {{-- Edit Address Form --}}
                    <div id="edit-address-{{ $address->id }}"
                         class="hidden border-t mt-5 pt-5">

                        <h3 class="font-semibold mb-4">
                            Edit Address
                        </h3>

                        <form action="{{ route('customer.addresses.update', $address->id) }}"
                              method="POST"
                              data-address-form>

                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <input name="name"
                                       value="{{ $address->name }}"
                                       required
                                       placeholder="Full Name"
                                       class="border rounded-lg p-3">


                                <input name="mobile"
                                       value="{{ $address->mobile }}"
                                       required
                                       maxlength="10"
                                       placeholder="Mobile"
                                       class="border rounded-lg p-3">


                                <input name="address_line1"
                                       value="{{ $address->address_line1 }}"
                                       required
                                       placeholder="Address Line 1"
                                       class="border rounded-lg p-3">


                                <input name="address_line2"
                                       value="{{ $address->address_line2 }}"
                                       placeholder="Address Line 2"
                                       class="border rounded-lg p-3">


                                <input name="landmark"
                                       value="{{ $address->landmark }}"
                                       placeholder="Landmark"
                                       class="border rounded-lg p-3">


                                {{-- EDIT PIN CODE --}}
                                <div>

                                    <input name="pincode"
                                           value="{{ $address->pincode }}"
                                           required
                                           maxlength="6"
                                           minlength="6"
                                           pattern="[0-9]{6}"
                                           inputmode="numeric"
                                           placeholder="PIN Code"
                                           data-address-pincode
                                           class="border rounded-lg p-3 w-full">

                                    <p data-pincode-message
                                       class="text-xs mt-2 min-h-4"></p>

                                </div>


                                <input name="city"
                                       value="{{ $address->city }}"
                                       required
                                       placeholder="City / District"
                                       data-address-city
                                       class="border rounded-lg p-3">


                                <input name="state"
                                       value="{{ $address->state }}"
                                       required
                                       placeholder="State"
                                       data-address-state
                                       class="border rounded-lg p-3">


                                <input type="hidden"
                                       name="country"
                                       value="{{ $address->country ?: 'India' }}"
                                       data-address-country>


                                <select name="address_type"
                                        required
                                        class="border rounded-lg p-3">

                                    <option value="home" @selected($address->address_type === 'home')>
                                        Home
                                    </option>

                                    <option value="work" @selected($address->address_type === 'work')>
                                        Work
                                    </option>

                                    <option value="other" @selected($address->address_type === 'other')>
                                        Other
                                    </option>

                                </select>

                            </div>


                            <button type="submit"
                                    class="mt-4 bg-[#24583B] text-white px-6 py-3 rounded-lg">
                                Update Address
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="bg-gray-50 rounded-xl p-10 text-center">
                    <p class="text-gray-500">
                        You haven't saved any addresses yet.
                    </p>
                </div>

            @endforelse


            {{-- Pagination --}}
            <div class="mt-5">
                {{ $addresses->links() }}
            </div>

        </div>

    </div>

</div>

@endsection


{{-- INDIA POST PIN CODE API --}}
@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    /**
     * India Post API
     * Automatically fetches District, State and Country.
     */
    document.querySelectorAll('[data-address-pincode]').forEach(function (pincodeInput) {

        let lastFetchedPincode = '';
        let currentRequest = null;


        // Allow only six numeric digits
        pincodeInput.addEventListener('input', function () {

            this.value = this.value.replace(/\D/g, '').slice(0, 6);

            if (this.value !== lastFetchedPincode) {
                lastFetchedPincode = '';
            }

            // Automatically call API when 6 digits are entered
            if (this.value.length === 6) {
                fetchPincodeDetails(this);
            }

        });


        // Also support manually leaving the PIN field
        pincodeInput.addEventListener('blur', function () {

            if (this.value.length === 6) {
                fetchPincodeDetails(this);
            }

        });


        async function fetchPincodeDetails(input) {

            const pincode = input.value.trim();

            if (!/^[0-9]{6}$/.test(pincode)) {
                return;
            }

            if (pincode === lastFetchedPincode) {
                return;
            }

            const form = input.closest('form');

            const cityInput = form.querySelector('[data-address-city]');
            const stateInput = form.querySelector('[data-address-state]');
            const countryInput = form.querySelector('[data-address-country]');
            const message = form.querySelector('[data-pincode-message]');


            if (!cityInput || !stateInput || !countryInput || !message) {
                return;
            }


            // Cancel previous request if the PIN changes
            if (currentRequest) {
                currentRequest.abort();
            }

            currentRequest = new AbortController();

            message.textContent = 'Fetching PIN code details...';
            message.className = 'text-xs mt-2 text-blue-600';


            try {

                const response = await fetch(
                    `https://api.postalpincode.in/pincode/${encodeURIComponent(pincode)}`,
                    {
                        method: 'GET',
                        signal: currentRequest.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


                if (!response.ok) {
                    throw new Error('Unable to connect to India Post API.');
                }


                const result = await response.json();


                if (
                    !result ||
                    !result[0] ||
                    result[0].Status !== 'Success' ||
                    !result[0].PostOffice ||
                    result[0].PostOffice.length === 0
                ) {

                    throw new Error('Invalid PIN code. Please check your PIN code.');

                }


                // First Post Office returned by API
                const details = result[0].PostOffice[0];


                // Populate address fields
                cityInput.value = details.District || '';
                stateInput.value = details.State || '';
                countryInput.value = details.Country || 'India';


                lastFetchedPincode = pincode;


                message.textContent =
                    '✓ Location found: ' +
                    details.District + ', ' +
                    details.State;

                message.className = 'text-xs mt-2 text-green-700 font-semibold';


            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                lastFetchedPincode = '';

                message.textContent = error.message;
                message.className = 'text-xs mt-2 text-red-600';


            } finally {

                currentRequest = null;

            }

        }

    });

});

</script>

@endpush
