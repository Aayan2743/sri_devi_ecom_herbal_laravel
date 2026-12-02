
@extends('admin.layouts.app')

@section('title', 'Banners')
@section('page-heading', 'Website Banners')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Banners</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage your website homepage banners.
            </p>
        </div>

        <a href="{{ route('admin.banners.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">
            <span>+</span>
            Add New Banner
        </a>
    </div>

    {{-- Search and Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.banners.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search banner title..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-600 focus:outline-none"
            >

            <select name="status"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-green-700 hover:bg-green-800 text-white rounded-lg px-4 py-2 text-sm">
                    Search
                </button>

                <a href="{{ route('admin.banners.index') }}"
                   class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Banner Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">All Banners</h3>

            <span class="text-sm text-gray-500">
                {{ $banners->total() }} banners
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="px-4 py-3">Banner Details</th>
                        <th class="px-4 py-3">Button</th>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($banners as $banner)

                        <tr class="hover:bg-gray-50">

                            {{-- Image --}}
                            <td class="px-4 py-3">
                                <img
                                    src="{{ asset('storage/' . $banner->desktop_image) }}"
                                    alt="{{ $banner->alt_text ?? $banner->title ?? 'Banner' }}"
                                    class="w-28 h-16 object-cover rounded-lg border"
                                    loading="lazy"
                                >
                            </td>

                            {{-- Details --}}
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">
                                    {{ $banner->title ?: 'Untitled Banner' }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ Str::limit($banner->subtitle, 60) }}
                                </p>

                                @if($banner->mobile_image)
                                    <span class="inline-block mt-1 text-xs text-blue-600">
                                        Mobile image available
                                    </span>
                                @endif
                            </td>

                            {{-- Button --}}
                            <td class="px-4 py-3">
                                @if($banner->button_text)
                                    <span class="text-gray-700">
                                        {{ $banner->button_text }}
                                    </span>
                                @else
                                    <span class="text-gray-400">No button</span>
                                @endif
                            </td>

                            {{-- Sort order --}}
                            <td class="px-4 py-3">
                                {{ $banner->sort_order }}
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                @if($banner->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.banners.edit', $banner) }}"
                                       class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.banners.toggle-status', $banner) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-yellow-50 text-yellow-700 hover:bg-yellow-100">
                                            {{ $banner->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.banners.destroy', $banner) }}"
                                          data-confirm="Are you sure you want to delete this banner?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="text-gray-400 text-4xl mb-3">🖼️</div>

                                <p class="font-medium text-gray-700">
                                    No banners found
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Add your first website banner.
                                </p>

                                <a href="{{ route('admin.banners.create') }}"
                                   class="inline-block mt-4 text-green-700 font-medium hover:underline">
                                    + Add Banner
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($banners->hasPages())
            <div class="p-4 border-t">
                {{ $banners->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
