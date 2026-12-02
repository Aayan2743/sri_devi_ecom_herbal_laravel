
@extends('admin.layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Blog Categories</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your blog categories.</p>
        </div>

        <a href="{{ route('admin.blog-categories.create') }}"
           class="px-5 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm">
            + Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-50 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border rounded-xl p-4">
        <form method="GET" action="{{ route('admin.blog-categories.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search category..."
                   class="border rounded-lg px-3 py-2 text-sm">

            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="1" @selected(request('status') === '1')>Active</option>
                <option value="0" @selected(request('status') === '0')>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">
                    Filter
                </button>

                <a href="{{ route('admin.blog-categories.index') }}"
                   class="px-4 py-2 bg-gray-100 rounded-lg text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Slug</th>
                        <th class="px-5 py-4">Blogs</th>
                        <th class="px-5 py-4">Order</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $category->slug }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $category->blogs_count }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $category->sort_order }}
                            </td>

                            <td class="px-5 py-4">
                                @if($category->is_active)
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.blog-categories.edit', $category) }}"
                                       class="text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.blog-categories.toggle-status', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-amber-600">
                                            {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.blog-categories.destroy', $category) }}"
                                          data-confirm="Are you sure you want to delete this category?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                No blog categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
