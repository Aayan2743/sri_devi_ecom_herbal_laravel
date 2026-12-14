@extends('admin.layouts.app')

@section('title', 'Product Images')

@section('content')
<div class="min-h-screen bg-slate-50/70 px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-7">

        {{-- Page header --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-800 px-6 py-7 sm:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white ring-1 ring-white/20">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.7"/>
                                <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.7"/>
                                <path d="m21 15-5-5L5 21" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <div class="mb-1 flex flex-wrap items-center gap-2 text-xs font-medium uppercase tracking-[0.18em] text-emerald-100/80">
                                <span>Catalogue</span>
                                <span class="text-emerald-300/60">/</span>
                                <span>Product media</span>
                            </div>
                            <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Product Images</h1>
                            <p class="mt-1.5 text-sm text-emerald-50/80">
                                Manage the gallery and presentation images for
                                <span class="font-semibold text-white">{{ $product->name }}</span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('admin.products.index') }}"
                       class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/60 sm:self-auto">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Back to Products
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 divide-y divide-slate-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                <div class="flex items-center gap-3 px-6 py-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.7"/><path d="m3 16 5-5 4 4 3-3 6 6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Gallery images</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $product->images->count() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 px-6 py-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 3v18m9-9H3" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Upload status</p>
                        <p class="text-sm font-semibold text-slate-900">Ready for images</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 px-6 py-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 3 4 6v5c0 5 3.4 8.2 8 10 4.6-1.8 8-5 8-10V6l-8-3Z" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Primary image</p>
                        <p class="text-sm font-semibold text-slate-900">{{ $product->images->contains('is_primary', true) ? 'Set' : 'Not set' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Upload section --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Upload product images</h2>
                        <p class="mt-0.5 text-sm text-slate-500">Add, crop and prepare images for your product gallery.</p>
                    </div>
                </div>
                <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    Image editor enabled
                </span>
            </div>

            <div class="p-6 sm:p-7">
                <form action="{{ route('admin.products.images.store', $product) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      id="productImagesForm"
                      class="space-y-6">
                    @csrf

                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-4 sm:p-5">
                        @include('admin.product-images._image-editor')
                    </div>

                    <div class="max-w-2xl">
                        <label for="alt_text" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alternative text
                            <span class="font-normal text-slate-400">(SEO & accessibility)</span>
                        </label>
                        <input
                            id="alt_text"
                            type="text"
                            name="alt_text"
                            value="{{ old('alt_text', $product->name) }}"
                            maxlength="255"
                            placeholder="Describe the product image"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"
                        >
                        @error('alt_text')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-500">Choose your images, adjust the crop, then upload the prepared images.</p>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Upload Cropped Images
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Existing images --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Existing images</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Manage image details, display order and your primary product image.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ $product->images->count() }} {{ \Illuminate\Support\Str::plural('image', $product->images->count()) }}
                </span>
            </div>

            <div class="p-6 sm:p-7">
                @if($product->images->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.6"/><circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.6"/><path d="m21 15-5-5L5 21" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h3 class="mt-4 text-sm font-semibold text-slate-900">No images yet</h3>
                        <p class="mt-1 text-sm text-slate-500">Upload your first product image using the upload panel above.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach($product->images as $image)
                            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg hover:shadow-slate-900/5">
                                <div class="relative aspect-square overflow-hidden bg-slate-100">
                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $image->alt_text ?? $product->name }}"
                                        class="h-full w-full object-contain p-3 transition duration-500 group-hover:scale-[1.03]"
                                        loading="lazy"
                                    >

                                    <div class="absolute inset-x-0 top-0 flex items-start justify-between p-3">
                                        @if($image->is_primary)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-700 px-3 py-1.5 text-[11px] font-semibold text-white shadow-sm">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.8 6.2 6.7.6-5 4.5 1.4 6.6L12 16.5l-5.9 3.4 1.4-6.6-5-4.5 6.7-.6L12 2Z"/></svg>
                                                Primary image
                                            </span>
                                        @else
                                            <span class="rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-semibold text-slate-600 shadow-sm backdrop-blur">Gallery image</span>
                                        @endif
                                        <span class="rounded-lg bg-slate-900/65 px-2 py-1 text-[10px] font-medium text-white">#{{ $image->sort_order }}</span>
                                    </div>
                                </div>

                                <div class="space-y-4 p-4">
                                    <form action="{{ route('admin.products.images.update', [$product, $image]) }}" method="POST" class="space-y-3">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label for="alt_text_{{ $image->id }}" class="mb-1.5 block text-xs font-semibold text-slate-600">Alternative text</label>
                                            <input id="alt_text_{{ $image->id }}"
                                                   type="text"
                                                   name="alt_text"
                                                   value="{{ $image->alt_text }}"
                                                   maxlength="255"
                                                   class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10">
                                        </div>

                                        <div>
                                            <label for="sort_order_{{ $image->id }}" class="mb-1.5 block text-xs font-semibold text-slate-600">Display order</label>
                                            <input id="sort_order_{{ $image->id }}"
                                                   type="number"
                                                   name="sort_order"
                                                   min="0"
                                                   value="{{ $image->sort_order }}"
                                                   required
                                                   class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10">
                                        </div>

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-slate-900 px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-slate-900/10">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m5 12 4 4L19 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            Save image details
                                        </button>
                                    </form>

                                    @unless($image->is_primary)
                                        <form action="{{ route('admin.products.images.primary', [$product, $image]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-xs font-semibold text-emerald-800 transition hover:border-emerald-300 hover:bg-emerald-100 focus:outline-none focus:ring-4 focus:ring-emerald-600/10">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m12 3 2.8 6.2 6.7.6-5 4.5 1.4 6.6L12 16.5l-5.9 3.4 1.4-6.6-5-4.5 6.7-.6L12 3Z" stroke-width="1.6" stroke-linejoin="round"/></svg>
                                                Set as primary
                                            </button>
                                        </form>
                                    @endunless

                                    <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                                          method="POST"
                                          data-confirm="Are you sure you want to delete this product image?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-200 bg-white px-3 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-600/10">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            Delete image
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

    </div>
</div>
@endsection
