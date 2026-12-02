<div class="space-y-4" data-product-image-editor>

    <label class="block text-sm font-medium">
        Select Product Images
    </label>

    <input
        type="file"
        accept="image/jpeg,image/png,image/webp"
        multiple
        data-product-image-input
    >

    <input
        type="hidden"
        value="1"
        data-product-image-aspect
    >

    <div
        data-product-image-previews
        class="grid grid-cols-2 md:grid-cols-4 gap-4"
    ></div>

    <div data-product-image-outputs></div>

</div>