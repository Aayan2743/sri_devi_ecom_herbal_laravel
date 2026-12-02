
@extends('admin.layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Blog Category</h1>
            <p class="text-sm text-gray-500 mt-1">Update category details.</p>
        </div>

        <a href="{{ route('admin.blog-categories.index') }}"
           class="px-4 py-2 bg-gray-100 rounded-lg text-sm">
            Back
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

    <form method="POST"
          action="{{ route('admin.blog-categories.update', $category) }}"
          class="bg-white border rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-2">Category Name *</label>
            <input type="text" name="name"
                   value="{{ old('name', $category->name) }}"
                   required maxlength="255"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">URL Slug</label>
            <input type="text" name="slug"
                   value="{{ old('slug', $category->slug) }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-lg px-3 py-2">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Sort Order</label>
            <input type="number" name="sort_order"
                   value="{{ old('sort_order', $category->sort_order) }}"
                   min="0" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1"
                   id="is_active"
                   @checked(old('is_active', $category->is_active))
                   class="w-4 h-4">
            <label for="is_active" class="text-sm font-medium">
                Active Category
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t pt-5">
            <a href="{{ route('admin.blog-categories.index') }}"
               class="px-5 py-2.5 bg-gray-100 rounded-lg text-sm">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-2.5 bg-green-700 text-white rounded-lg text-sm">
                Update Category
            </button>
        </div>
    </form>
</div>
@endsection
