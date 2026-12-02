
@extends('layouts.frontend')

@section('title', 'My Addresses - Sri Devi Herbals')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

   
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

    {{-- Page Heading --}}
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
                <h2 class="text-xl font-semibold mb-5">Add New Address</h2>

                <form action="{{ route('customer.addresses.store') }}" method="POST">
                    @csrf

                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Mobile Number *</label>
                            <input type="text" name="mobile" value="{{ old('mobile') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Address Line 1 *</label>
                            <input type="text" name="address_line1" value="{{ old('address_line1') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Address Line 2</label>
                            <input type="text" name="address_line2" value="{{ old('address_line2') }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Landmark</label>
                            <input type="text" name="landmark" value="{{ old('landmark') }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">City *</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">State *</label>
                            <input type="text" name="state" value="{{ old('state') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">PIN Code *</label>
                            <input type="text" name="pincode" value="{{ old('pincode') }}"
                                   required class="w-full border rounded-lg p-3">
                        </div>

                        <input type="hidden" name="country" value="India">

                        <div>
                            <label class="block text-sm font-medium mb-1">Address Type *</label>
                            <select name="address_type" required class="w-full border rounded-lg p-3">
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
            <h2 class="text-xl font-semibold mb-5">Saved Addresses</h2>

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

                    <p class="text-gray-600 text-sm mt-4">
                        {{ $address->address_line1 }},
                        {{ $address->address_line2 ? $address->address_line2 . ', ' : '' }}
                        {{ $address->landmark ? $address->landmark . ', ' : '' }}
                        {{ $address->city }},
                        {{ $address->state }} - {{ $address->pincode }},
                        {{ $address->country }}
                    </p>

                    <div class="flex flex-wrap gap-4 mt-5">

                        @if(!$address->is_default)
                            <form action="{{ route('customer.addresses.default', $address->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button class="text-green-700 text-sm font-semibold">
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

                            <button class="text-red-600 text-sm font-semibold">
                                Delete
                            </button>
                        </form>

                    </div>

                    {{-- Edit Address Form --}}
                    <div id="edit-address-{{ $address->id }}"
                         class="hidden border-t mt-5 pt-5">

                        <h3 class="font-semibold mb-4">Edit Address</h3>

                        <form action="{{ route('customer.addresses.update', $address->id) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <input name="name" value="{{ $address->name }}"
                                       required placeholder="Full Name"
                                       class="border rounded-lg p-3">

                                <input name="mobile" value="{{ $address->mobile }}"
                                       required placeholder="Mobile"
                                       class="border rounded-lg p-3">

                                <input name="address_line1" value="{{ $address->address_line1 }}"
                                       required placeholder="Address Line 1"
                                       class="border rounded-lg p-3">

                                <input name="address_line2" value="{{ $address->address_line2 }}"
                                       placeholder="Address Line 2"
                                       class="border rounded-lg p-3">

                                <input name="landmark" value="{{ $address->landmark }}"
                                       placeholder="Landmark"
                                       class="border rounded-lg p-3">

                                <input name="city" value="{{ $address->city }}"
                                       required placeholder="City"
                                       class="border rounded-lg p-3">

                                <input name="state" value="{{ $address->state }}"
                                       required placeholder="State"
                                       class="border rounded-lg p-3">

                                <input name="pincode" value="{{ $address->pincode }}"
                                       required placeholder="PIN Code"
                                       class="border rounded-lg p-3">

                                <input type="hidden" name="country" value="India">

                                <select name="address_type" required class="border rounded-lg p-3">
                                    <option value="home" @selected($address->address_type === 'home')>Home</option>
                                    <option value="work" @selected($address->address_type === 'work')>Work</option>
                                    <option value="other" @selected($address->address_type === 'other')>Other</option>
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
                    <p class="text-gray-500">You haven't saved any addresses yet.</p>
                </div>

            @endforelse

            <div class="mt-5">
                {{ $addresses->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
