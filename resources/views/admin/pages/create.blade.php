
@extends('admin.layouts.app')

@section('content')
<div class="p-6 max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Create Page</h1>
            <p class="text-sm text-gray-500 mt-1">Add a new website page.</p>
        </div>

        <a href="{{ route('admin.pages.index') }}"
           class="px-4 py-2 bg-gray-100 rounded-lg text-sm">
            Back to Pages
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-lg">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pages.store') }}"
          class="bg-white border rounded-xl p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">Page Title *</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       required
                       class="w-full border rounded-lg px-3 py-2"
                       placeholder="About Us">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}"
                       class="w-full border rounded-lg px-3 py-2"
                       placeholder="about-us">
                <p class="text-xs text-gray-400 mt-1">Leave empty to generate automatically.</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Page Content</label>
            <textarea name="content" id="pageContent" rows="12"
                      class="w-full border rounded-lg p-3">{{ old('content') }}</textarea>
        </div>

        <div class="border-t pt-5 space-y-4">
            <h2 class="font-semibold text-gray-800">SEO Settings</h2>

            <div>
                <label class="block text-sm font-medium mb-2">SEO Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                       class="w-full border rounded-lg px-3 py-2"
                       placeholder="About Sri Devi Herbals">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Meta Description</label>
                <textarea name="meta_description" rows="3"
                          class="w-full border rounded-lg px-3 py-2"
                          placeholder="Describe this page for search engines">{{ old('meta_description') }}</textarea>
            </div>
        </div>

        <div class="border-t pt-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">Sort Order</label>
                <input type="number" name="sort_order"
                       value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="flex items-center gap-3 pt-7">
                <input type="checkbox" name="is_active" value="1"
                       id="is_active" @checked(old('is_active', true))
                       class="w-4 h-4">
                <label for="is_active" class="text-sm font-medium">
                    Publish this page
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t pt-5">
            <a href="{{ route('admin.pages.index') }}"
               class="px-5 py-2.5 bg-gray-100 rounded-lg text-sm">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm">
                Save Page
            </button>
        </div>
    </form>
</div>
@endsection
