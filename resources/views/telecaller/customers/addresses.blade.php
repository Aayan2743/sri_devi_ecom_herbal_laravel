\
@extends('telecaller.layouts.app')

@section('title', 'Customer Addresses')
@section('page-heading', 'Customer Addresses')

@section('content')

<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Saved Addresses</h2>
            <p class="text-sm text-gray-500">
                {{ $customer->name }} - Customer #{{ $customer->id }}
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('telecaller.customers.show', $customer->id) }}"
               class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>

            <button type="button"
                    onclick="document.getElementById('addAddressForm').classList.toggle('hidden')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                <i class="fas fa-plus mr-1"></i> Add Address
            </button>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-50 text-green-700 border border-green-200 rounded-lg p-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-3 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Address Form --}}
    <div id="addAddressForm" class="hidden bg-white border rounded-xl p-5">

        <h3 class="font-semibold text-gray-800 mb-4">Add New Address</h3>

        <form method="POST"
              action="{{ route('telecaller.customers.addresses.store', $customer->id) }}">

            @csrf

            @include('telecaller.customers.partials.address-form', [
                'address' => null,
                'formId' => 'add'
            ])

            <div class="flex justify-end gap-2 mt-5">
                <button type="button"
                        onclick="document.getElementById('addAddressForm').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg text-sm">
                    Cancel
                </button>

                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                    Save Address
                </button>
            </div>
        </form>
    </div>

    {{-- Address Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        @forelse($addresses as $address)

            <div class="bg-white border rounded-xl p-4">

                <div class="flex justify-between items-start gap-3">

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            {{ $address->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-phone mr-1"></i>
                            {{ $address->mobile }}
                        </p>
                    </div>

                    <div class="flex gap-2 flex-wrap">

                        <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-600">
                            {{ ucfirst($address->address_type ?? 'Address') }}
                        </span>

                        @if($address->is_default)
                            <span class="text-xs px-2 py-1 rounded bg-green-50 text-green-700">
                                Default
                            </span>
                        @endif

                    </div>
                </div>

                <div class="border-t mt-3 pt-3 text-sm text-gray-600 space-y-1">

                    <p>{{ $address->address_line1 }}</p>

                    @if($address->address_line2)
                        <p>{{ $address->address_line2 }}</p>
                    @endif

                    @if($address->landmark)
                        <p>Landmark: {{ $address->landmark }}</p>
                    @endif

                    <p>
                        {{ $address->city }},
                        {{ $address->state }} -
                        {{ $address->pincode }}
                    </p>

                    <p>{{ $address->country }}</p>

                </div>

                {{-- Edit Button --}}
                <div class="border-t mt-4 pt-3">

                    <button type="button"
                            onclick="document.getElementById('editAddress{{ $address->id }}').classList.toggle('hidden')"
                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-edit mr-1"></i> Edit Address
                    </button>

                </div>

                {{-- Edit Form --}}
                <div id="editAddress{{ $address->id }}" class="hidden mt-4 border-t pt-4">

                    <h4 class="font-semibold text-gray-800 mb-3">
                        Update Address
                    </h4>

                    <form method="POST"
                          action="{{ route('telecaller.customers.addresses.update', [$customer->id, $address->id]) }}">

                        @csrf
                        @method('PUT')

                        @include('telecaller.customers.partials.address-form', [
                            'address' => $address,
                            'formId' => 'edit'.$address->id
                        ])

                        <div class="flex justify-end gap-2 mt-5">

                            <button type="button"
                                    onclick="document.getElementById('editAddress{{ $address->id }}').classList.add('hidden')"
                                    class="px-4 py-2 border rounded-lg text-sm">
                                Cancel
                            </button>

                            <button type="submit"
                                    class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                                Update Address
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        @empty

            <div class="col-span-full bg-white border rounded-xl p-8 text-center text-gray-500">
                No saved addresses found. Add the customer's first address.
            </div>

        @endforelse

    </div>

    @if(method_exists($addresses, 'hasPages') && $addresses->hasPages())
        <div>{{ $addresses->links() }}</div>
    @endif

</div>

@endsection
