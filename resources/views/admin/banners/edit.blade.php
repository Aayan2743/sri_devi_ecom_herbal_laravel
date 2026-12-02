
@extends('admin.layouts.app')

@section('title', 'Edit Banner')
@section('page-heading', 'Edit Banner')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Banner</h2>
            <p class="text-sm text-gray-500 mt-1">
                Update banner details and images.
            </p>
        </div>

        <a href="{{ route('admin.banners.index') }}"
           class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-50">
            Back
        </a>
    </div>

    <form method="POST"
          action="{{ route('admin.banners.update', $banner) }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- Banner Details --}}
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">

            <h3 class="font-semibold text-gray-800 border-b pb-3">
                Banner Details
            </h3>

            <div>
                <label class="block text-sm font-medium mb-1">Banner Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $banner->title) }}"
                       class="w-full border rounded-lg px-3 py-2">
                @error('title')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subtitle</label>
                <textarea name="subtitle"
                          rows="3"
                          class="w-full border rounded-lg px-3 py-2">{{ old('subtitle', $banner->subtitle) }}</textarea>
                @error('subtitle')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Image Alt Text</label>
                <input type="text"
                       name="alt_text"
                       value="{{ old('alt_text', $banner->alt_text) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

        </div>

        {{-- Desktop Image --}}
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">

            <h3 class="font-semibold text-gray-800 border-b pb-3">
                Desktop Banner Image
            </h3>

            <p class="text-xs text-gray-500">
                Recommended ratio: 16:5. Maximum file size: 5 MB.
                Select a new image only if you want to replace the existing one.
            </p>

            <div data-image-editor
                 data-editor-type="banner"
                 class="space-y-3">

                <input type="hidden" value="3.2" data-image-aspect>

                <input type="file"
                       name="desktop_image"
                       accept="image/webp"
                       data-image-output
                       class="hidden">

                <input type="file"
                       accept="image/jpeg,image/png,image/webp"
                       data-image-input
                       class="hidden">

                <button type="button"
                        data-image-choose
                        class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm">
                    Change Desktop Image
                </button>

                <div class="border rounded-lg p-3 bg-gray-50">
                    <img data-image-preview
                         src="{{ asset('storage/' . $banner->desktop_image) }}"
                         class="w-full max-h-64 object-contain rounded-lg"
                         alt="Desktop banner preview">

                    <div data-image-placeholder class="hidden text-center py-10 text-gray-400">
                        No desktop image selected
                    </div>
                </div>

            </div>

            @error('desktop_image')
                <p class="text-red-600 text-xs">{{ $message }}</p>
            @enderror

        </div>

        {{-- Mobile Image --}}
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">

            <h3 class="font-semibold text-gray-800 border-b pb-3">
                Mobile Banner Image
            </h3>

            <p class="text-xs text-gray-500">
                Optional. Recommended ratio: 4:5. Maximum file size: 5 MB.
            </p>

            <div data-image-editor
                 data-editor-type="banner"
                 class="space-y-3">

                <input type="hidden" value="0.8" data-image-aspect>

                <input type="file"
                       name="mobile_image"
                       accept="image/webp"
                       data-image-output
                       class="hidden">

                <input type="file"
                       accept="image/jpeg,image/png,image/webp"
                       data-image-input
                       class="hidden">

                <button type="button"
                        data-image-choose
                        class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm">
                    {{ $banner->mobile_image ? 'Change Mobile Image' : 'Choose Mobile Image' }}
                </button>

                <div class="border rounded-lg p-3 bg-gray-50">
                    <img data-image-preview
                         @if($banner->mobile_image)
                             src="{{ asset('storage/' . $banner->mobile_image) }}"
                         @endif
                         class="{{ $banner->mobile_image ? '' : 'hidden' }} max-h-64 mx-auto object-contain rounded-lg"
                         alt="Mobile banner preview">

                    <div data-image-placeholder
                         class="{{ $banner->mobile_image ? 'hidden' : '' }} text-center py-10 text-gray-400">
                        No mobile image selected
                    </div>
                </div>

            </div>

            @error('mobile_image')
                <p class="text-red-600 text-xs">{{ $message }}</p>
            @enderror

        </div>

        {{-- Button Settings --}}
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">

            <h3 class="font-semibold text-gray-800 border-b pb-3">
                Banner Button Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Button Text</label>
                    <input type="text"
                           name="button_text"
                           value="{{ old('button_text', $banner->button_text) }}"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Button URL</label>
                    <input type="text"
                           name="button_url"
                           value="{{ old('button_url', $banner->button_url) }}"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('button_url')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Open Link In</label>
                    <select name="target" class="w-full border rounded-lg px-3 py-2">
                        <option value="_self" @selected(old('target', $banner->target) === '_self')>
                            Same Tab
                        </option>
                        <option value="_blank" @selected(old('target', $banner->target) === '_blank')>
                            New Tab
                        </option>
                    </select>
                </div>

            </div>

        </div>

        {{-- Display Settings --}}
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">

            <h3 class="font-semibold text-gray-800 border-b pb-3">
                Display Settings
            </h3>

            <div>
                <label class="block text-sm font-medium mb-1">Sort Order</label>
                <input type="number"
                       name="sort_order"
                       min="0"
                       value="{{ old('sort_order', $banner->sort_order) }}"
                       class="w-full md:w-64 border rounded-lg px-3 py-2">
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $banner->is_active))>
                <span class="text-sm text-gray-700">Active Banner</span>
            </label>

        </div>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('admin.banners.index') }}"
               class="px-5 py-2.5 border rounded-lg text-sm">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white rounded-lg text-sm font-medium">
                Update Banner
            </button>

        </div>

    </form>

</div>

@endsection
