
@extends('admin.layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Product Images</h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage images for {{ $product->name }}
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}"
           class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
            Back to Products
        </a>
    </div>

    {{-- Upload Form --}}
   
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    <h2 class="text-lg font-semibold text-gray-800 mb-4">
        Upload Product Images sdsdsds
    </h2>

    <form
        action="{{ route('admin.products.images.store', $product) }}"
        method="POST"
        enctype="multipart/form-data"
        id="productImagesForm"
    >
        @csrf

        @include('admin.product-images._image-editor')

        <div class="mt-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Alternative Text
            </label>

            <input
                type="text"
                name="alt_text"
                value="{{ old('alt_text', $product->name) }}"
                maxlength="255"
                class="w-full rounded-lg border border-gray-300 px-4 py-2"
            >
        </div>

        <button
            type="submit"
            class="mt-5 px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
        >
            Upload Cropped Images
        </button>

    </form>
</div>


    {{-- Existing Images --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-lg font-semibold text-gray-800">
                Existing Images
            </h2>

            <span class="text-sm text-gray-500">
                {{ $product->images->count() }} Images
            </span>
        </div>

        @if($product->images->isEmpty())
            <div class="text-center py-12 text-gray-500">
                No product images uploaded yet.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                @foreach($product->images as $image)
                    <div class="border border-gray-200 rounded-xl overflow-hidden">

                        <div class="relative bg-gray-100 aspect-square">
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $image->alt_text ?? $product->name }}"
                                class="w-full h-full object-contain"
                                loading="lazy"
                            >

                            @if($image->is_primary)
                                <span class="absolute top-3 left-3 bg-green-600 text-white text-xs px-3 py-1 rounded-full">
                                    Primary Image
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-3">

                            <form action="{{ route('admin.products.images.update', [$product, $image]) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="text-xs text-gray-500">Alt Text</label>
                                    <input type="text"
                                           name="alt_text"
                                           value="{{ $image->alt_text }}"
                                           maxlength="255"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>

                                <div>
                                    <label class="text-xs text-gray-500">Display Order</label>
                                    <input type="number"
                                           name="sort_order"
                                           min="0"
                                           value="{{ $image->sort_order }}"
                                           required
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>

                                <button type="submit"
                                        class="w-full bg-gray-800 text-white rounded-lg py-2 text-sm hover:bg-gray-900">
                                    Update Image
                                </button>
                            </form>

                            @unless($image->is_primary)
                                <form action="{{ route('admin.products.images.primary', [$product, $image]) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="w-full border border-green-600 text-green-700 rounded-lg py-2 text-sm hover:bg-green-50">
                                        Set as Primary
                                    </button>
                                </form>
                            @endunless

                            <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                                  method="POST"
                                  data-confirm="Are you sure you want to delete this product image?">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full border border-red-300 text-red-600 rounded-lg py-2 text-sm hover:bg-red-50">
                                    Delete Image
                                </button>
                            </form>

                        </div>
                    </div>
                @endforeach

            </div>
        @endif
    </div>

</div>
@endsection
