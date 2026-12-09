
@extends('telecaller.layouts.app')

@section('title', 'Calling Records')
@section('page-heading', 'Calling Records')

@section('content')

<div class="space-y-5">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Calling Records</h2>
            <p class="text-sm text-gray-500 mt-1">
                View and manage calling activities of all telecallers.
            </p>
        </div>

        <a href="{{ route('telecaller.customers.index') }}"
           class="px-4 py-2 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-medium">
            <i class="fas fa-plus mr-1"></i>
            Add New Call
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white border rounded-xl p-4">

        <form method="GET"
              action="{{ route('telecaller.calling-records.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Search Customer
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Customer name or mobile..."
                       class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Call Status
                </label>
                <select name="call_status"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">All Statuses</option>
                    <option value="connected" @selected(request('call_status') === 'connected')>
                        Connected
                    </option>
                    <option value="busy" @selected(request('call_status') === 'busy')>
                        Busy
                    </option>
                    <option value="no_answer" @selected(request('call_status') === 'no_answer')>
                        No Answer
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Call Outcome
                </label>
                <select name="call_outcome"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">All Outcomes</option>
                    <option value="interested" @selected(request('call_outcome') === 'interested')>
                        Interested
                    </option>
                    <option value="follow_up" @selected(request('call_outcome') === 'follow_up')>
                        Follow-up
                    </option>
                    <option value="not_interested" @selected(request('call_outcome') === 'not_interested')>
                        Not Interested
                    </option>
                    <option value="order_ready" @selected(request('call_outcome') === 'order_ready')>
                        Order Ready
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Telecaller
                </label>
                <select name="telecaller_id"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">All Telecallers</option>

                    @foreach($telecallers as $telecaller)
                        <option value="{{ $telecaller->id }}"
                            @selected((string) request('telecaller_id') === (string) $telecaller->id)>
                            {{ $telecaller->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    From Date
                </label>
                <input type="date"
                       name="date_from"
                       value="{{ request('date_from') }}"
                       class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    To Date
                </label>
                <input type="date"
                       name="date_to"
                       value="{{ request('date_to') }}"
                       class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="px-5 py-2 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm">
                    <i class="fas fa-search mr-1"></i>
                    Search
                </button>

                <a href="{{ route('telecaller.calling-records.index') }}"
                   class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Calling Records Table --}}
    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="font-bold text-gray-800">All Calling Records</h3>

            <span class="text-xs text-gray-500">
                {{ $callLogs->total() }} records
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm whitespace-nowrap">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-3">Date & Time</th>
                        <th class="text-left px-4 py-3">Customer</th>
                        <th class="text-left px-4 py-3">Telecaller</th>
                        <th class="text-center px-4 py-3">Call Type</th>
                        <th class="text-center px-4 py-3">Call Status</th>
                        <th class="text-left px-4 py-3">Lead Source</th>
                        <th class="text-center px-4 py-3">Outcome</th>
                        <th class="text-left px-4 py-3">Follow-up</th>
                        <th class="text-left px-4 py-3">Remarks</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($callLogs as $call)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 text-gray-600">
                                {{ $call->created_at?->format('d M Y') }}
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $call->created_at?->format('h:i A') }}
                                </p>
                            </td>

                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">
                                    {{ $call->customer->name ?? 'Customer unavailable' }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $call->customer->mobile ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $call->telecaller->name ?? 'Unknown' }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ ucfirst($call->call_type) }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs
                                    {{ $call->call_status === 'connected'
                                        ? 'bg-green-50 text-green-700'
                                        : 'bg-orange-50 text-orange-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $call->call_status)) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ ucfirst(str_replace('_', ' ', $call->lead_source ?? '-')) }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs bg-blue-50 text-blue-700">
                                    {{ ucfirst(str_replace('_', ' ', $call->call_outcome)) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                @if($call->next_followup_at)
                                    {{ $call->next_followup_at->format('d M Y, h:i A') }}
                                @else
                                    —
                                @endif
                            </td>

                            <td class="px-4 py-3 text-gray-600 max-w-xs whitespace-normal">
                                {{ $call->remarks ?: '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <i class="fas fa-phone-slash text-3xl text-gray-300"></i>
                                <p class="font-semibold text-gray-700 mt-3">
                                    No calling records found
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Try changing your filters or add a new call.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($callLogs->hasPages())
            <div class="p-4 border-t">
                {{ $callLogs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
