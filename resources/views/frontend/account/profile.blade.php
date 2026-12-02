
@extends('layouts.customer')

@section('customer-content')

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            Dashboard
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Welcome back, {{ auth('customer')->user()->name }}!
        </p>
    </div>

    {{-- Account Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">

        <a href="{{ route('customer.addresses.index') }}"
           class="border border-gray-200 rounded-xl p-5 hover:border-green-500 transition">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">My Addresses</p>
                    <h3 class="text-lg font-bold text-gray-900 mt-2">
                        Manage Addresses
                    </h3>
                </div>

                <div class="w-12 h-12 bg-green-50 text-green-700 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-location-dot text-xl"></i>
                </div>
            </div>

            <p class="text-sm text-gray-500 mt-3">
                Add, edit and manage your delivery addresses.
            </p>
        </a>

        <div class="border border-gray-200 rounded-xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Account Status</p>
                    <h3 class="text-lg font-bold text-green-700 mt-2">
                        Active
                    </h3>
                </div>

                <div class="w-12 h-12 bg-green-50 text-green-700 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-user-check text-xl"></i>
                </div>
            </div>

            <p class="text-sm text-gray-500 mt-3">
                Your customer account is active.
            </p>
        </div>

    </div>

    {{-- Customer Information --}}
    <div class="border border-gray-200 rounded-xl p-5">

        <h3 class="font-semibold text-gray-900 mb-5">
            Account Information
        </h3>

        <div class="space-y-4">

            <div>
                <p class="text-sm text-gray-500">Full Name</p>
                <p class="font-medium text-gray-900">
                    {{ auth('customer')->user()->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-medium text-gray-900">
                    {{ auth('customer')->user()->email }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Mobile Number</p>
                <p class="font-medium text-gray-900">
                    {{ auth('customer')->user()->mobile ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Member Since</p>
                <p class="font-medium text-gray-900">
                    {{ auth('customer')->user()->created_at->format('d M Y') }}
                </p>
            </div>

        </div>

    </div>

@endsection
