
@extends('admin.layouts.app')

@section('page-heading', 'Telecaller Management')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Telecallers
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage your telecaller accounts and access.
            </p>
        </div>

        <a href="{{ route('admin.telecallers.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3
                  bg-[#24583B] text-white rounded-lg text-sm font-semibold
                  hover:bg-[#173D2B] transition shadow-sm">

            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>

            Add Telecaller
        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Telecallers</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                {{ number_format($totalTelecallers) }}
            </h3>
        </div>

        <div class="bg-white rounded-xl border border-green-100 p-5 shadow-sm">
            <p class="text-sm text-green-600">Active Telecallers</p>
            <h3 class="text-3xl font-bold text-green-700 mt-2">
                {{ number_format($activeTelecallers) }}
            </h3>
        </div>

        <div class="bg-white rounded-xl border border-red-100 p-5 shadow-sm">
            <p class="text-sm text-red-600">Inactive Telecallers</p>
            <h3 class="text-3xl font-bold text-red-600 mt-2">
                {{ number_format($inactiveTelecallers) }}
            </h3>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">

        <form method="GET"
              action="{{ route('admin.telecallers.index') }}"
              class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">

                <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"
                            stroke-width="2"/>
                    <path d="m21 21-4.35-4.35"
                          stroke-width="2"/>
                </svg>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name, email or mobile..."
                       class="w-full border border-gray-200 rounded-lg
                              pl-10 pr-4 py-3 text-sm
                              focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

            <button type="submit"
                    class="px-6 py-3 bg-gray-800 text-white rounded-lg
                           text-sm font-medium hover:bg-black transition">
                Search
            </button>

            @if($search !== '')
                <a href="{{ route('admin.telecallers.index') }}"
                   class="px-5 py-3 bg-gray-100 text-gray-700
                          rounded-lg text-sm font-medium text-center
                          hover:bg-gray-200 transition">
                    Clear
                </a>
            @endif

        </form>

    </div>

    {{-- Telecaller Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">
                All Telecallers
            </h3>
            <p class="text-xs text-gray-500 mt-1">
                Showing {{ $telecallers->firstItem() ?? 0 }}
                to {{ $telecallers->lastItem() ?? 0 }}
                of {{ $telecallers->total() }} records
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Telecaller</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Mobile</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Last Login</th>
                        <th class="px-5 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($telecallers as $telecaller)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Name --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full
                                                bg-green-100 text-green-700
                                                flex items-center justify-center
                                                font-bold">

                                        {{ strtoupper(substr($telecaller->name, 0, 1)) }}

                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $telecaller->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            ID: #{{ $telecaller->id }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $telecaller->email }}
                            </td>

                            {{-- Mobile --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $telecaller->mobile }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if($telecaller->is_active)
                                    <span class="inline-flex px-3 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            {{-- Last Login --}}
                            <td class="px-5 py-4 text-gray-500">

                                {{ $telecaller->last_login_at
                                    ? $telecaller->last_login_at->format('d M Y, h:i A')
                                    : 'Never logged in' }}

                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.telecallers.edit', $telecaller) }}"
                                       title="Edit"
                                       class="w-9 h-9 rounded-lg bg-blue-50
                                              text-blue-600 flex items-center
                                              justify-center hover:bg-blue-100 transition">

                                        <svg class="w-4 h-4" fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-8.5a2.12 2.12 0 113 3L12 16l-4 1 1-4 8.5-8.5z"/>
                                        </svg>

                                    </a>

                                    {{-- Activate / Deactivate --}}
                                    <form method="POST"
                                          action="{{ route('admin.telecallers.toggle-status', $telecaller) }}"
                                          onsubmit="return confirm('Are you sure you want to change this telecaller status?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                title="{{ $telecaller->is_active ? 'Deactivate' : 'Activate' }}"
                                                class="w-9 h-9 rounded-lg
                                                       {{ $telecaller->is_active
                                                            ? 'bg-red-50 text-red-600 hover:bg-red-100'
                                                            : 'bg-green-50 text-green-600 hover:bg-green-100' }}
                                                       flex items-center justify-center transition">

                                            @if($telecaller->is_active)
                                                <svg class="w-4 h-4" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @endif

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">

                                <div class="text-gray-400 mb-3">
                                    <svg class="w-12 h-12 mx-auto"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"
                                                stroke-width="1.5"/>
                                        <path d="M5 21v-2a7 7 0 0114 0v2"
                                              stroke-width="1.5"/>
                                    </svg>
                                </div>

                                <h3 class="font-semibold text-gray-700">
                                    No Telecallers Found
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Create your first telecaller account.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($telecallers->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $telecallers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
