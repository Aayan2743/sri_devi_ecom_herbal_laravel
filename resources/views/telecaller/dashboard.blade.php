
@extends('telecaller.layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Welcome, {{ auth('telecaller')->user()->name }}!
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Here is your telecaller workspace overview.
    </p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

    <div class="bg-white rounded-xl border p-5">
        <p class="text-sm text-gray-500">Total Customers</p>
        <h2 class="text-3xl font-bold text-gray-800 mt-3">
            {{ $totalCustomers }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">All registered customers</p>
    </div>

    <div class="bg-white rounded-xl border p-5">
        <p class="text-sm text-gray-500">Calls Completed</p>
        <h2 class="text-3xl font-bold text-blue-600 mt-3">
            {{ $callsCompleted }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Total completed calls</p>
    </div>

    <div class="bg-white rounded-xl border p-5">
        <p class="text-sm text-gray-500">Follow-ups Pending</p>
        <h2 class="text-3xl font-bold text-orange-500 mt-3">
            {{ $followUpsPending }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Scheduled customer follow-ups</p>
    </div>

    <div class="bg-white rounded-xl border p-5">
        <p class="text-sm text-gray-500">Orders Created</p>
        <h2 class="text-3xl font-bold text-green-600 mt-3">
            {{ $ordersCreated }}
        </h2>
        <p class="text-xs text-gray-400 mt-2">Orders created by you</p>
    </div>

</div>

<!-- Quick Actions -->
<div class="mt-8 bg-white border rounded-xl p-6">
    <h3 class="font-semibold text-lg mb-4">Quick Actions</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <div class="border rounded-lg p-4">
            <h4 class="font-semibold">All Customers</h4>
                    <a href="{{ route('telecaller.customers.index') }}"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-users"></i>
                    <span>All Customers</span>
                </a>
        </div>

        <div class="border rounded-lg p-4">
            <h4 class="font-semibold">Call History</h4>
            <p class="text-sm text-gray-500 mt-1">
                Review your previous customer calls.
            </p>
        </div>

        <div class="border rounded-lg p-4">
            <h4 class="font-semibold">Follow-ups</h4>
            <p class="text-sm text-gray-500 mt-1">
                Check customers who need another call.
            </p>
        </div>

    </div>
</div>

@endsection
