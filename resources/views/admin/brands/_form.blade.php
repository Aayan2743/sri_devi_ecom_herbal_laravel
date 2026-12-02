
@csrf

@if(isset($brand))
    @method('PUT')
@endif

<div class="space-y-5">

    <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">
            Brand Name *
        </label>
        <input type="text" name="name"
            value="{{ old('name', $brand->name ?? '') }}"
            required maxlength="150"
            placeholder="Example: Sri Devi Herbals"
            class="w-full rounded-lg border px-4 py-2.5">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">
            Brand Logo
        </label>

        @if(isset($brand) && $brand->logo)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $brand->logo) }}"
                    alt="{{ $brand->name }}"
                    class="h-20 w-20 rounded-lg border object-contain p-2">
            </div>
        @endif

        <input type="file" name="logo"
            accept="image/jpeg,image/png,image/webp"
            class="w-full rounded-lg border p-2.5">

        <p class="mt-1 text-xs text-gray-400">
            JPG, PNG or WebP. Maximum 5 MB.
            Leave empty to keep the existing logo when editing.
        </p>

        @error('logo')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">
            Website URL
        </label>
        <input type="url" name="website_url"
            value="{{ old('website_url', $brand->website_url ?? '') }}"
            placeholder="https://example.com"
            class="w-full rounded-lg border px-4 py-2.5">
        @error('website_url')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">
            Description
        </label>
        <textarea name="description" rows="4"
            placeholder="Enter brand description..."
            class="w-full rounded-lg border px-4 py-2.5">{{ old('description', $brand->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-gray-700">
            Display Order
        </label>
        <input type="number" name="sort_order" min="0"
            value="{{ old('sort_order', $brand->sort_order ?? 0) }}"
            class="w-full rounded-lg border px-4 py-2.5">
    </div>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', $brand->is_active ?? true))
            class="accent-green-700">
        <span class="text-sm text-gray-700">Active brand</span>
    </label>

    <div class="flex flex-wrap gap-3 border-t pt-5">
        <button type="submit"
            class="rounded-lg bg-green-700 px-5 py-2.5 text-white hover:bg-green-800">
            {{ isset($brand) ? 'Update Brand' : 'Save Brand' }}
        </button>

        <a href="{{ route('admin.brands.index') }}"
            class="rounded-lg border px-5 py-2.5 text-gray-600">
            Cancel
        </a>
    </div>

</div>
