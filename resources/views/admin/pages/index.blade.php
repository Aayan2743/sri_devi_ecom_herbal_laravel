
@extends('admin.layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Website Pages</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your website content pages.</p>
        </div>

        <a href="{{ route('admin.pages.create') }}"
           class="px-5 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-medium">
            + Add New Page
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-50 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('admin.pages.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search page title or slug..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">

            <select name="status"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="1" @selected(request('status') === '1')>Active</option>
                <option value="0" @selected(request('status') === '0')>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">
                    Filter
                </button>

                <a href="{{ route('admin.pages.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Page Details</th>
                        <th class="px-5 py-4">URL Slug</th>
                        <th class="px-5 py-4">Order</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($pages as $page)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $pages->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $page->title }}
                                </div>
                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $page->meta_title ?: 'No SEO title' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                /{{ $page->slug }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $page->sort_order }}
                            </td>

                            <td class="px-5 py-4">
                                @if($page->is_active)
                                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-xs">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    <a href="{{ route('admin.pages.edit', $page) }}"
                                       class="text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.pages.toggle-status', $page) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-amber-600 hover:text-amber-800">
                                            {{ $page->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.pages.destroy', $page) }}"
                                          data-confirm="Are you sure you want to delete this page?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                                No pages found. Create your first website page.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $pages->links() }}
        </div>
    </div>

</div>
@endsection
