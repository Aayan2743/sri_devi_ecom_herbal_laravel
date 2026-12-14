
@csrf

@if(isset($product))
    @method('PUT')
@endif

<div class="space-y-5">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

        {{-- LEFT COLUMN --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- GENERAL INFORMATION --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <h3 class="text-base font-semibold text-gray-800">General Information</h3>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Product Name *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $product->name ?? '') }}"
                        required maxlength="200"
                        placeholder="Enter product name"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">SKU</label>
                    <input type="text" name="sku"
                        value="{{ old('sku', $product->sku ?? '') }}"
                        maxlength="100"
                        placeholder="Enter product SKU"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    @error('sku') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-gray-400">Individual variations can have their own SKUs later.</p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">HSN Code</label>
                    <input type="text" name="hsn_code"
                        value="{{ old('hsn_code', $product->hsn_code ?? '') }}"
                        inputmode="numeric" maxlength="20" pattern="[0-9]*"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="Enter HSN Code"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    @error('hsn_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-gray-400">Used for GST and shipping documentation.</p>
                </div>
            </div>

            {{-- PRICING --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <h3 class="text-base font-semibold text-gray-800">Pricing & Tax</h3>

                <div id="simplePriceFields" class="grid gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Regular Price (₹) *</label>
                        <input type="number" name="price" id="productPrice"
                            min="0" step="0.01"
                            value="{{ old('price', $product->price ?? '') }}"
                            placeholder="0.00"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Sale Price (₹)</label>
                        <input type="number" name="sale_price"
                            min="0" step="0.01"
                            value="{{ old('sale_price', $product->sale_price ?? '') }}"
                            placeholder="0.00"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('sale_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- PURCHASE COST --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Purchase Cost (₹)
                        </label>
                        <input type="number" name="purchase_cost"
                            min="0" step="0.01"
                            value="{{ old('purchase_cost', $product->purchase_cost ?? '') }}"
                            placeholder="Enter purchase cost"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('purchase_cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-400">
                            Internal cost used for profit calculations.
                        </p>
                    </div>

                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">Tax Rate (%)</label>
                        <input type="number" name="tax_rate"
                            min="0" max="100" step="0.01"
                            value="{{ old('tax_rate', $product->tax_rate ?? 0) }}"
                            placeholder="0"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @error('tax_rate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center sm:pt-7">
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="tax_inclusive" value="1"
                                @checked(old('tax_inclusive', $product->tax_inclusive ?? false))
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            Tax included in displayed price
                        </label>
                    </div>
                </div>
            </div>

            {{-- PRODUCT DESCRIPTIONS --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-5">
                <h3 class="text-base font-semibold text-gray-800">Product Descriptions</h3>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Short Description</label>

                    <div id="shortDescriptionEditor" class="bg-white rounded-lg"
                        style="min-height:150px;"></div>

                    <textarea name="short_description" id="shortDescription"
                        class="hidden">{{ old('short_description', $product->short_description ?? '') }}</textarea>

                    @error('short_description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-gray-400">Enter a short product summary.</p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Full Description</label>

                    <div id="fullDescriptionEditor" class="bg-white rounded-lg"
                        style="min-height:300px;"></div>

                    <textarea name="description" id="fullDescription"
                        class="hidden">{{ old('description', $product->description ?? '') }}</textarea>

                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-gray-400">Add complete product details, benefits and usage instructions.</p>
                </div>
            </div>

            {{-- SEO --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <h3 class="text-base font-semibold text-gray-800">SEO Information</h3>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">SEO Title</label>
                    <input type="text" name="seo_title"
                        value="{{ old('seo_title', $product->seo_title ?? '') }}"
                        maxlength="255"
                        placeholder="Enter SEO title"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    @error('seo_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Meta Description</label>
                    <textarea name="meta_description" rows="3" maxlength="500"
                        placeholder="Enter meta description"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                    @error('meta_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SEO TAGS --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        SEO Tags / Keywords
                    </label>

                    <input type="text" id="seoTagInput"
                        placeholder="Type a keyword and press Enter"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    <div id="seoTagsList" class="mt-3 flex flex-wrap gap-2"></div>

                    <div id="seoTagsHidden"></div>

                    @error('seo_tags')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @error('seo_tags.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-gray-400">
                        Add relevant keywords individually. Press Enter or comma after each keyword.
                    </p>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="space-y-5">

            {{-- ORGANIZATION --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <h3 class="text-base font-semibold text-gray-800">Organization</h3>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Category</label>
                    <select name="category_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                                {{ $category->parent_id ? '— ' : '' }}{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Brand</label>
                    <select name="brand_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected((string) old('brand_id', $product->brand_id ?? '') === (string) $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Product Type *</label>
                    <select name="product_type" id="productType" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="simple"
                            @selected(old('product_type', $product->product_type ?? 'simple') === 'simple')>
                            Simple Product
                        </option>
                        <option value="variable"
                            @selected(old('product_type', $product->product_type ?? '') === 'variable')>
                            Variable Product
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-400">Variable products get prices through their variations.</p>
                </div>
            </div>

            {{-- PRODUCT IMAGES --}}
            {{-- <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Product Images</h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Upload and crop product images.
                    </p>
                </div>

                @if(isset($product) && $product->images->isNotEmpty())
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-700">Existing Images</p>

                        <div class="grid grid-cols-3 gap-3">
                            @foreach($product->images as $image)
                                <div class="relative overflow-hidden rounded-lg border border-gray-200">
                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $image->alt_text ?? $product->name }}"
                                        class="h-24 w-full object-cover">

                                    @if($image->is_primary)
                                        <span class="absolute left-1 top-1 rounded bg-indigo-600 px-2 py-0.5 text-[10px] font-medium text-white">
                                            Primary
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <p class="mt-2 text-xs text-gray-400">
                            Existing images are retained. Use the image manager to remove or reorder them.
                        </p>
                    </div>
                @endif

                @include('admin.product-images._image-editor')

                @error('images')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('images.*')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-400">
                    Supported format: WebP. Maximum size: 5 MB per image.
                </p>
            </div> --}}



{{-- PRODUCT IMAGES --}}
<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">

    <div>
        <h3 class="text-base font-semibold text-gray-800">Product Images</h3>
        <p class="mt-1 text-xs text-gray-500">
            Upload and crop product images.
        </p>
    </div>

    @if(isset($product) && $product->images->isNotEmpty())
        <div>
            <p class="mb-2 text-sm font-medium text-gray-700">Existing Images</p>

            <div class="grid grid-cols-3 gap-3">
                @foreach($product->images as $image)
                    <div class="relative overflow-hidden rounded-lg border border-gray-200">
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="{{ $image->alt_text ?? $product->name }}"
                            class="h-24 w-full object-cover">

                        @if($image->is_primary)
                            <span class="absolute left-1 top-1 rounded bg-indigo-600 px-2 py-0.5 text-[10px] font-medium text-white">
                                Primary
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>

            <p class="mt-2 text-xs text-gray-400">
                Existing images are retained. Use the image manager to remove or reorder them.
            </p>
        </div>
    @endif

    @include('admin.product-images._image-editor')

    @error('images')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    @error('images.*')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <p class="text-xs text-gray-400">
        Supported format: WebP. Maximum size: 5 MB per image.
    </p>
</div>


{{-- PRODUCT VIDEO --}}
<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">

    <div>
        <h3 class="text-base font-semibold text-gray-800">Product Video</h3>
        <p class="mt-1 text-xs text-gray-500">
            Add a YouTube or Vimeo video link for this product.
        </p>
    </div>

    <div>
        <label for="video_url" class="mb-2 block text-sm font-medium text-gray-700">
            Video URL
        </label>

        <input
            type="url"
            id="video_url"
            name="video_url"
            value="{{ old('video_url', $product->video_url ?? '') }}"
            placeholder="https://www.youtube.com/watch?v=..."
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

        @error('video_url')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <p class="text-xs text-gray-400">
        Paste your product demonstration or promotional video link.
    </p>

</div>


            {{-- INVENTORY --}}
            <div id="simpleInventoryFields"
                class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">

                <div>
                    <h3 class="text-base font-semibold text-gray-800">Inventory Management</h3>
                    <p class="mt-1 text-xs text-gray-500">Manage stock availability for this product.</p>
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="manage_stock" id="manageStock" value="1"
                        @checked(old('manage_stock', $product->manage_stock ?? true))
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600">
                    Enable stock management
                </label>

                <div id="stockQuantityField">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" id="stockQuantity"
                        min="0" step="1"
                        value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('stock_quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-gray-400">Available quantity in stock.</p>
                </div>
            </div>

            {{-- PRODUCT SETTINGS --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
                <h3 class="text-base font-semibold text-gray-800">Product Settings</h3>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Display Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_featured" value="1"
                        @checked(old('is_featured', $product->is_featured ?? false))
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600">
                    Featured Product
                </label>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', $product->is_active ?? true))
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600">
                    Active Product
                </label>
            </div>

        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5">
        <a href="{{ route('admin.products.index') }}"
            class="rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
            Cancel
        </a>

        <button type="submit"
            class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            {{ isset($product) ? 'Update Product' : 'Save Product' }}
        </button>
    </div>

</div>

{{-- QUILL EDITOR --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const shortEditorElement = document.getElementById('shortDescriptionEditor');

    if (!shortEditorElement || shortEditorElement.dataset.initialized) {
        return;
    }

    const toolbarOptions = [
        [{ header: [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        [{ color: [] }, { background: [] }],
        [{ align: [] }],
        ['link', 'blockquote'],
        ['clean']
    ];

    const shortEditor = new Quill('#shortDescriptionEditor', {
        theme: 'snow',
        placeholder: 'Write a short product description...',
        modules: { toolbar: toolbarOptions }
    });

    const fullEditor = new Quill('#fullDescriptionEditor', {
        theme: 'snow',
        placeholder: 'Write complete product details...',
        modules: { toolbar: toolbarOptions }
    });

    shortEditorElement.dataset.initialized = 'true';

    const shortContent = document.getElementById('shortDescription').value;
    const fullContent = document.getElementById('fullDescription').value;

    if (shortContent) {
        shortEditor.clipboard.dangerouslyPasteHTML(shortContent);
    }

    if (fullContent) {
        fullEditor.clipboard.dangerouslyPasteHTML(fullContent);
    }

    document.getElementById('productForm').addEventListener('submit', function () {
        document.getElementById('shortDescription').value = shortEditor.root.innerHTML;
        document.getElementById('fullDescription').value = fullEditor.root.innerHTML;
    });

});
</script>

{{-- SEO TAGS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('seoTagInput');
    const list = document.getElementById('seoTagsList');
    const hiddenContainer = document.getElementById('seoTagsHidden');

    if (!input || input.dataset.initialized) return;

    input.dataset.initialized = 'true';

    let tags = @json(old('seo_tags', $product->seo_tags ?? []));

    if (!Array.isArray(tags)) {
        tags = [];
    }

    tags = tags.filter(tag => typeof tag === 'string');

    function renderTags() {
        list.innerHTML = '';
        hiddenContainer.innerHTML = '';

        tags.forEach((tag, index) => {

            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700';

            const text = document.createElement('span');
            text.textContent = tag;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.className = 'text-base leading-none text-indigo-500 hover:text-red-600';
            remove.setAttribute('aria-label', 'Remove ' + tag);

            remove.addEventListener('click', function () {
                tags.splice(index, 1);
                renderTags();
            });

            chip.appendChild(text);
            chip.appendChild(remove);
            list.appendChild(chip);

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'seo_tags[]';
            hidden.value = tag;

            hiddenContainer.appendChild(hidden);
        });
    }

    function addTag(value) {
        const tag = value.trim().replace(/,$/, '').trim();

        if (!tag || tag.length > 100) return;

        const exists = tags.some(item =>
            item.toLowerCase() === tag.toLowerCase()
        );

        if (!exists) {
            tags.push(tag);
            renderTags();
        }

        input.value = '';
    }

    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ',') {
            event.preventDefault();
            addTag(input.value);
        }
    });

    input.addEventListener('blur', function () {
        if (input.value.trim()) {
            addTag(input.value);
        }
    });

    renderTags();

});
</script>

{{-- PRODUCT TYPE / INVENTORY LOGIC --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('productType');
    const priceFields = document.getElementById('simplePriceFields');
    const priceInput = document.getElementById('productPrice');
    const inventoryFields = document.getElementById('simpleInventoryFields');
    const manageStock = document.getElementById('manageStock');
    const stockQuantity = document.getElementById('stockQuantity');
    const stockQuantityField = document.getElementById('stockQuantityField');

    if (!typeSelect) return;

    function toggleProductFields() {
        const isSimple = typeSelect.value === 'simple';

        priceFields.classList.toggle('hidden', !isSimple);
        inventoryFields.classList.toggle('hidden', !isSimple);

        priceInput.required = isSimple;
        stockQuantity.required = isSimple && manageStock.checked;

        manageStock.disabled = !isSimple;
        stockQuantity.disabled = !isSimple || !manageStock.checked;

        stockQuantityField.classList.toggle('hidden', !manageStock.checked);
    }

    manageStock.addEventListener('change', toggleProductFields);
    typeSelect.addEventListener('change', toggleProductFields);

    toggleProductFields();

});
</script>

<style>
    #shortDescriptionEditor .ql-editor {
        min-height: 110px;
        font-size: 14px;
    }

    #fullDescriptionEditor .ql-editor {
        min-height: 250px;
        font-size: 14px;
    }

    .ql-toolbar.ql-snow,
    .ql-container.ql-snow {
        border-color: #d1d5db;
    }

    .ql-toolbar.ql-snow {
        border-radius: 8px 8px 0 0;
    }

    .ql-container.ql-snow {
        border-radius: 0 0 8px 8px;
    }
</style>
