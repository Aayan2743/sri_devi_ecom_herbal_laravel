
{{-- =====================================================
    CUSTOMER ADDRESS FORM
    Sri Devi Herbals - Telecaller Module
===================================================== --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- Full Name --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Full Name *
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $address->name ?? '') }}"
               placeholder="Enter full name"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
               required>
    </div>

    {{-- Mobile Number --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Mobile Number *
        </label>

        <input type="text"
               name="mobile"
               value="{{ old('mobile', $address->mobile ?? '') }}"
               placeholder="Enter mobile number"
               maxlength="20"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
               required>
    </div>

    {{-- Address Type --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Address Type
        </label>

        <select name="address_type"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">

            <option value="">Select Address Type</option>

            @foreach(['home', 'office', 'other'] as $type)
                <option value="{{ $type }}"
                    @selected(old('address_type', $address->address_type ?? '') === $type)>
                    {{ ucfirst($type) }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- Address Line 1 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Address Line 1 *
        </label>

        <input type="text"
               name="address_line1"
               value="{{ old('address_line1', $address->address_line1 ?? '') }}"
               placeholder="House number, street name"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
               required>
    </div>

    {{-- Address Line 2 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Address Line 2
        </label>

        <input type="text"
               name="address_line2"
               value="{{ old('address_line2', $address->address_line2 ?? '') }}"
               placeholder="Area, locality"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Landmark --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Landmark
        </label>

        <input type="text"
               name="landmark"
               value="{{ old('landmark', $address->landmark ?? '') }}"
               placeholder="Nearby landmark"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Pincode --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Pincode *
        </label>

        <input type="text"
               name="pincode"
               id="pincode_{{ $formId }}"
               value="{{ old('pincode', $address->pincode ?? '') }}"
               placeholder="Enter 6 digit pincode"
               maxlength="6"
               inputmode="numeric"
               autocomplete="postal-code"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
               required>

        <p id="pincode_status_{{ $formId }}"
           class="text-xs mt-1 text-gray-500"></p>
    </div>

    {{-- City / District --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            City / District *
        </label>

        <input type="text"
               name="city"
               id="city_{{ $formId }}"
               value="{{ old('city', $address->city ?? '') }}"
               placeholder="Enter city or district"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
               required>
    </div>

    {{-- State --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            State *
        </label>

        <input type="text"
               name="state"
               id="state_{{ $formId }}"
               value="{{ old('state', $address->state ?? '') }}"
               placeholder="Enter state"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
               required>
    </div>

    {{-- Country --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Country *
        </label>

        <input type="text"
               name="country"
               id="country_{{ $formId }}"
               value="{{ old('country', $address->country ?? 'India') }}"
               placeholder="Enter country"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
               required>
    </div>

    {{-- Default Address --}}
    <div class="md:col-span-2">

        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">

            <input type="checkbox"
                   name="is_default"
                   value="1"
                   @checked((bool) old('is_default', $address->is_default ?? false))
                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

            <span>Set as default delivery address</span>

        </label>

    </div>

</div>


{{-- =====================================================
    INDIA POST PINCODE API
===================================================== --}}

<script>
(function () {

    const formId = @json($formId);

    const pincode = document.getElementById('pincode_' + formId);
    const city = document.getElementById('city_' + formId);
    const state = document.getElementById('state_' + formId);
    const country = document.getElementById('country_' + formId);
    const status = document.getElementById('pincode_status_' + formId);

    if (!pincode || pincode.dataset.apiInitialized) {
        return;
    }

    pincode.dataset.apiInitialized = 'true';

    let controller = null;
    let debounceTimer = null;

    pincode.addEventListener('input', function () {

        const pin = this.value.replace(/\D/g, '').slice(0, 6);

        this.value = pin;

        clearTimeout(debounceTimer);

        if (controller) {
            controller.abort();
            controller = null;
        }

        if (pin.length !== 6) {
            status.textContent = '';
            status.className = 'text-xs mt-1 text-gray-500';
            return;
        }

        debounceTimer = setTimeout(async function () {

            controller = new AbortController();

            status.textContent = 'Fetching address details...';
            status.className = 'text-xs mt-1 text-blue-600';

            try {

                const response = await fetch(
                    `https://api.postalpincode.in/pincode/${pin}`,
                    {
                        method: 'GET',
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to connect to pincode API.');
                }

                const result = await response.json();

                if (
                    !Array.isArray(result) ||
                    result[0]?.Status !== 'Success' ||
                    !result[0]?.PostOffice?.length
                ) {
                    status.textContent = 'Invalid pincode. Please check.';
                    status.className = 'text-xs mt-1 text-red-600';
                    return;
                }

                const office = result[0].PostOffice[0];

                city.value = office.District || '';
                state.value = office.State || '';
                country.value = office.Country || 'India';

                status.textContent = 'Address details fetched successfully.';
                status.className = 'text-xs mt-1 text-green-600';

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                status.textContent = 'Unable to fetch details. Please enter manually.';
                status.className = 'text-xs mt-1 text-red-600';

            }

        }, 300);

    });

})();
</script>
