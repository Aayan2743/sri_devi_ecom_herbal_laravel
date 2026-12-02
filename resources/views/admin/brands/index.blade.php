
@extends('admin.layouts.app')

@section('title', 'Brands')
@section('page-heading', 'Brand Management')

@section('content')

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Brands</h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage your product brands.
            </p>
        </div>

        <a href="{{ route('admin.brands.create') }}"
            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm text-white hover:bg-green-800">
            + Add Brand
        </a>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.brands.index') }}"
        class="flex flex-wrap gap-2">
        <input type="text" name="search"
            value="{{ $search }}"
            placeholder="Search brands..."
            class="w-full max-w-sm rounded-lg border px-4 py-2.5">

        <button type="submit"
            class="rounded-lg bg-gray-800 px-5 py-2.5 text-white">
            Search
        </button>

        @if($search)
            <a href="{{ route('admin.brands.index') }}"
                class="rounded-lg border px-5 py-2.5 text-gray-600">
                Clear
            </a>
        @endif
    </form>

    {{-- Brand table --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="border-b p-4">
            <h3 class="font-semibold text-gray-800">
                All Brands
                <span class="ml-2 text-sm font-normal text-gray-500">
                    {{ $brands->total() }} brands
                </span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Logo</th>
                        <th class="px-5 py-4">Brand</th>
                        <th class="px-5 py-4">Website</th>
                        <th class="px-5 py-4">Display Order</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($brands as $brand)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg border bg-gray-50">
                                    @if($brand->logo)
                                        <img src="{{ asset('storage/' . $brand->logo) }}"
                                            alt="{{ $brand->name }}"
                                            class="h-full w-full object-contain"
                                            loading="lazy">
                                    @else
                                        <span class="text-xl">🏷️</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $brand->name }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    /{{ $brand->slug }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if($brand->website_url)
                                    <a href="{{ $brand->website_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-blue-600 hover:underline">
                                        Visit website
                                    </a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                {{ $brand->sort_order }}
                            </td>

                            <td class="px-5 py-4">
                                @if($brand->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('admin.brands.edit', $brand) }}"
                                        class="rounded-lg p-2 text-blue-600 hover:bg-blue-50"
                                        title="Edit Brand">
                                        ✏️
                                    </a>

                                    <form method="POST"
                                        action="{{ route('admin.brands.destroy', $brand) }}"
                                        data-confirm="Are you sure you want to delete {{ $brand->name }}?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg p-2 text-red-600 hover:bg-red-50"
                                            title="Delete Brand">
                                            🗑️
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-5 py-12 text-center text-gray-500">
                                No brands found. Add your first brand.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t p-4">
            {{ $brands->links() }}
        </div>

    </div>

</div>

@endsection
