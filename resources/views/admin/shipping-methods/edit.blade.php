
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    <div class="mb-6">
        <a href="{{ route('admin.shipping-methods.index') }}"
           class="text-sm text-green-700 hover:underline">
            ← Back to Shipping Methods
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Edit Shipping Method
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Update courier provider details.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('admin.shipping-methods.update', $shippingMethod->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Courier Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $shippingMethod->name) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Unique Code *
                </label>

                <input type="text"
                       name="code"
                       value="{{ old('code', $shippingMethod->code) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">

                <p class="mt-1 text-xs text-gray-500">
                    Keep the code unchanged if existing shipments use it.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Integration Type *
                </label>

                <select name="type"
                        id="shippingType"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3">

                    <option value="manual"
                        @selected(old('type', $shippingMethod->type) === 'manual')>
                        Manual Shipping
                    </option>

                    <option value="api"
                        @selected(old('type', $shippingMethod->type) === 'api')>
                        API Integration
                    </option>
                </select>
            </div>

            <div id="providerField">
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    API Provider
                </label>

                <input type="text"
                       name="provider"
                       value="{{ old('provider', $shippingMethod->provider) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Display Order
                </label>

                <input type="number"
                       name="sort_order"
                       min="0"
                       value="{{ old('sort_order', $shippingMethod->sort_order) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       id="is_active"
                       @checked(old('is_active', $shippingMethod->is_active) == '1')
                       class="h-4 w-4 rounded border-gray-300">

                <label for="is_active" class="text-sm text-gray-700">
                    Active
                </label>
            </div>

            <div class="flex flex-wrap gap-3 pt-3">
                <button type="submit"
                        class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">
                    Update Shipping Method
                </button>

                <a href="{{ route('admin.shipping-methods.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-gray-700">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('shippingType');
    const providerField = document.getElementById('providerField');
    const providerInput = providerField.querySelector('input[name="provider"]');

    function toggleProvider() {
        const isApi = typeSelect.value === 'api';
        providerField.style.display = isApi ? 'block' : 'none';
        providerInput.required = isApi;
    }

    typeSelect.addEventListener('change', toggleProvider);
    toggleProvider();
});
</script>
@endpush
