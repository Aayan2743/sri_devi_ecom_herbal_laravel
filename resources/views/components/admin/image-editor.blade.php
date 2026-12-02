
@props([
    'name' => 'image',
    'label' => 'Image',
    'value' => null,
    'aspectRatio' => 1,
    'help' => 'JPG, PNG or WebP. Maximum 5 MB.',
])

@php
    $editorId = 'image-editor-' . \Illuminate\Support\Str::uuid();
@endphp


    <div class="space-y-2"
     data-image-editor
     data-editor-type="category">
    <label class="block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    {{-- Actual cropped WebP file submitted to Laravel --}}
    <input type="file"
        name="{{ $name }}"
        accept="image/webp"
        class="hidden"
        data-image-output>

    {{-- Original image selection --}}
    <input type="file"
        id="{{ $editorId }}"
        accept="image/jpeg,image/png,image/webp"
        class="hidden"
        data-image-input>

    <div class="flex items-center gap-4">
        <div class="w-24 h-24 border rounded-lg overflow-hidden bg-gray-50 flex items-center justify-center">
            <img data-image-preview
                @if($value) src="{{ asset('storage/' . $value) }}" @endif
                class="w-full h-full object-cover {{ $value ? '' : 'hidden' }}"
                alt="{{ $label }}">

            <span data-image-placeholder
                class="text-3xl {{ $value ? 'hidden' : '' }}">
                📷
            </span>
        </div>

        <div class="space-y-2">
            <button type="button"
                data-image-choose
                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm">
                Choose Image
            </button>

            <p class="text-xs text-gray-400">{{ $help }}</p>

            @if($value)
                <p class="text-xs text-green-700">Existing image available</p>
            @endif
        </div>
    </div>

    <input type="hidden" value="{{ $aspectRatio }}" data-image-aspect>
</div>
