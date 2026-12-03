
@extends('admin.layouts.app')

@section('content')
<div class="p-6">

   <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Shipping Methods
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage courier providers and shipping options.
        </p>
    </div>

    <a href="{{ route('admin.shipping-methods.create') }}"
       class="rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">
        + Add Shipping Method
    </a>
</div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[800px] text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Courier Name</th>
                    <th class="px-5 py-4">Code</th>
                    <th class="px-5 py-4">Integration Type</th>
                    <th class="px-5 py-4">Provider</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($shippingMethods as $method)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4">
                            {{ $shippingMethods->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ $method->name }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $method->code }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-medium
                                {{ $method->type === 'api'
                                    ? 'bg-blue-100 text-blue-700'
                                    : 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper($method->type) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            {{ $method->provider ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-4">
                            @if($method->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
    <div class="flex items-center gap-2">

        {{-- Edit --}}
        <a href="{{ route('admin.shipping-methods.edit', $method->id) }}"
           class="rounded-lg bg-blue-100 px-4 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-200">
            Edit
        </a>

        {{-- Activate / Deactivate --}}
        <form action="{{ route('admin.shipping-methods.toggle-status', $method->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to change this shipping method status?')">

            @csrf
            @method('PATCH')

            @if($method->is_active)
                <button type="submit"
                        class="rounded-lg bg-red-100 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-200">
                    Deactivate
                </button>
            @else
                <button type="submit"
                        class="rounded-lg bg-green-100 px-4 py-2 text-xs font-semibold text-green-700 hover:bg-green-200">
                    Activate
                </button>
            @endif

        </form>

    </div>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                            No shipping methods found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $shippingMethods->links() }}
    </div>

</div>
@endsection
