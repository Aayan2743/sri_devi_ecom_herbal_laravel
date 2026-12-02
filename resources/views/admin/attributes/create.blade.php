
@extends('admin.layouts.app')

@section('title', 'Add Attribute')
@section('page-heading', 'Add Attribute')

@section('content')
<div class="max-w-2xl rounded-xl border bg-white p-6 shadow-sm">

    <h2 class="mb-6 text-xl font-bold text-gray-800">
        Create Attribute
    </h2>

    <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="mb-1 block text-sm font-medium">Attribute Name *</label>
            <input type="text" name="name" value="{{ old('name') }}"
                required maxlength="150" placeholder="Example: Size"
                class="w-full rounded-lg border px-4 py-2.5">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Input Type *</label>
            <select name="input_type" required class="w-full rounded-lg border px-4 py-2.5">
                <option value="select" @selected(old('input_type', 'select') === 'select')>Select</option>
                <option value="text" @selected(old('input_type') === 'text')>Text</option>
                <option value="color" @selected(old('input_type') === 'color')>Color</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Display Order</label>
            <input type="number" name="sort_order" min="0"
                value="{{ old('sort_order', 0) }}"
                class="w-full rounded-lg border px-4 py-2.5">
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_variant" value="1"
                @checked(old('is_variant')) class="accent-green-700">
            <span class="text-sm">Use this attribute for product variations</span>
        </label>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', true)) class="accent-green-700">
            <span class="text-sm">Active</span>
        </label>

        <div class="flex gap-3 border-t pt-5">
            <button type="submit"
                class="rounded-lg bg-green-700 px-5 py-2.5 text-white hover:bg-green-800">
                Save Attribute
            </button>

            <a href="{{ route('admin.attributes.index') }}"
                class="rounded-lg border px-5 py-2.5 text-gray-600">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
