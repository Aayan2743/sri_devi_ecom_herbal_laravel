
@csrf

@if(isset($product))
    @method('PUT')
@endif

<div class="space-y-6">

    {{-- Basic Information --}}
    <div class="rounded-xl border p-5 space-y-4">
        <h3 class="font-semibold text-gray-800">Basic Information</h3>

        <div>
            <label class="mb-1 block text-sm font-medium">Product Name *</label>
            <input type="text" name="name"
                value="{{ old('name', $product->name ?? '') }}"
                required maxlength="200"
                placeholder="Example: Natural Herbal Bath Powder"
                class="w-full rounded-lg border px-4 py-2.5">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">SKU</label>
            <input type="text" name="sku"
                value="{{ old('sku', $product->sku ?? '') }}"
                maxlength="100"
                placeholder="Example: SHB-001"
                class="w-full rounded-lg border px-4 py-2.5">
            @error('sku') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-gray-400">
                Unique product code. Individual variations will have their own SKUs later.
            </p>
        </div>


<div>
    <label class="mb-1 block text-sm font-medium">HSN Code</label>

    {{-- <input
        type="text"
        name="hsn_code"
        value="{{ old('hsn_code', $product->hsn_code ?? '') }}"
        maxlength="20"
        placeholder="Example: Enter HSN code"
        class="w-full rounded-lg border px-4 py-2.5"
    > --}}

    <input
    type="text"
    name="hsn_code"
    value="{{ old('hsn_code', $product->hsn_code ?? '') }}"
    inputmode="numeric"
    maxlength="20"
    pattern="[0-9]*"
    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
    placeholder="Enter HSN Code"
    class="w-full rounded-lg border-gray-300"
>

    @error('hsn_code')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <p class="mt-1 text-xs text-gray-400">
        Enter the applicable HSN code for GST and shipping documentation.
    </p>
</div>


        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Category</label>
                <select name="category_id"
                    class="w-full rounded-lg border px-4 py-2.5">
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
                <label class="mb-1 block text-sm font-medium">Brand</label>
                <select name="brand_id"
                    class="w-full rounded-lg border px-4 py-2.5">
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
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Product Type *</label>
            <select name="product_type" id="productType"
                required class="w-full rounded-lg border px-4 py-2.5">
                <option value="simple"
                    @selected(old('product_type', $product->product_type ?? 'simple') === 'simple')>
                    Simple Product
                </option>
                <option value="variable"
                    @selected(old('product_type', $product->product_type ?? '') === 'variable')>
                    Variable Product
                </option>
            </select>
            <p class="mt-1 text-xs text-gray-400">
                Simple products have one price. Variable products get prices through their variations.
            </p>
        </div>
    </div>

    {{-- Pricing --}}
    <div class="rounded-xl border p-5 space-y-4">
        <h3 class="font-semibold text-gray-800">Pricing & Tax</h3>

        <div id="simplePriceFields">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Regular Price (₹) *</label>
                    <input type="number" name="price" id="productPrice"
                        min="0" step="0.01"
                        value="{{ old('price', $product->price ?? '') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                    @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Sale Price (₹)</label>
                    <input type="number" name="sale_price"
                        min="0" step="0.01"
                        value="{{ old('sale_price', $product->sale_price ?? '') }}"
                        class="w-full rounded-lg border px-4 py-2.5">
                    @error('sale_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Tax Rate (%)</label>
                <input type="number" name="tax_rate"
                    min="0" max="100" step="0.01"
                    value="{{ old('tax_rate', $product->tax_rate ?? 0) }}"
                    class="w-full rounded-lg border px-4 py-2.5">
                @error('tax_rate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pt-7">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="tax_inclusive" value="1"
                        @checked(old('tax_inclusive', $product->tax_inclusive ?? false))
                        class="accent-green-700">
                    Tax included in displayed price
                </label>
            </div>
        </div>
    </div>


{{-- Inventory Management --}}
<div id="simpleInventoryFields" class="rounded-xl border bg-white p-5 space-y-4">

    <div>
        <h3 class="font-semibold text-gray-800">Inventory Management</h3>
        <p class="mt-1 text-sm text-gray-500">
            Manage stock availability for this simple product.
        </p>
    </div>

    <label class="flex items-center gap-2 text-sm font-medium">
        <input
            type="checkbox"
            name="manage_stock"
            id="manageStock"
            value="1"
            @checked(old('manage_stock', $product->manage_stock ?? true))
            class="accent-green-700"
        >
        Enable stock management
    </label>

    <div id="stockQuantityField">
        <label class="mb-1 block text-sm font-medium">
            Stock Quantity *
        </label>

        <input
            type="number"
            name="stock_quantity"
            id="stockQuantity"
            min="0"
            step="1"
            value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
            required
            class="w-full rounded-lg border px-4 py-2.5"
        >

        @error('stock_quantity')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-xs text-gray-400">
            Enter the available quantity. Stock is not checked when stock management is disabled.
        </p>
    </div>

</div>

   
{{-- Rich Text Descriptions --}}
<div class="rounded-xl border bg-white p-5 space-y-5">

    <h3 class="font-semibold text-gray-800">
        Product Descriptions
    </h3>

    {{-- Short Description --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Short Description
        </label>

        <div id="shortDescriptionEditor"
             class="bg-white"
             style="min-height:150px;">
        </div>

        <textarea
            name="short_description"
            id="shortDescription"
            class="hidden">{{ old('short_description', $product->short_description ?? '') }}</textarea>

        @error('short_description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-xs text-gray-400">
            Enter a short product summary.
        </p>
    </div>

    {{-- Full Description --}}
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Full Description
        </label>

        <div id="fullDescriptionEditor"
             class="bg-white"
             style="min-height:300px;">
        </div>

        <textarea
            name="description"
            id="fullDescription"
            class="hidden">{{ old('description', $product->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-xs text-gray-400">
            Add complete product details, benefits and usage instructions.
        </p>
    </div>

</div>

    {{-- SEO --}}
    <div class="rounded-xl border p-5 space-y-4">
        <h3 class="font-semibold text-gray-800">SEO Information</h3>

        <div>
            <label class="mb-1 block text-sm font-medium">SEO Title</label>
            <input type="text" name="seo_title"
                value="{{ old('seo_title', $product->seo_title ?? '') }}"
                maxlength="255"
                class="w-full rounded-lg border px-4 py-2.5">
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Meta Description</label>
            <textarea name="meta_description" rows="3" maxlength="500"
                class="w-full rounded-lg border px-4 py-2.5">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
        </div>
    </div>

    {{-- Settings --}}
    <div class="rounded-xl border p-5 space-y-4">
        <h3 class="font-semibold text-gray-800">Product Settings</h3>

        <div>
            <label class="mb-1 block text-sm font-medium">Display Order</label>
            <input type="number" name="sort_order" min="0"
                value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                class="w-full rounded-lg border px-4 py-2.5">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1"
                @checked(old('is_featured', $product->is_featured ?? false))
                class="accent-green-700">
            Featured Product
        </label>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $product->is_active ?? true))
                class="accent-green-700">
            Active Product
        </label>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap gap-3 border-t pt-5">
        <button type="submit"
            class="rounded-lg bg-green-700 px-6 py-2.5 text-white hover:bg-green-800">
            {{ isset($product) ? 'Update Product' : 'Save Product' }}
        </button>

        <a href="{{ route('admin.products.index') }}"
            class="rounded-lg border px-6 py-2.5 text-gray-600">
            Cancel
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toolbarOptions = [
        [{ 'header': [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'align': [] }],
        ['link', 'blockquote'],
        ['clean']
    ];

    // Short description editor
    const shortEditor = new Quill('#shortDescriptionEditor', {
        theme: 'snow',
        placeholder: 'Write a short product description...',
        modules: {
            toolbar: toolbarOptions
        }
    });

    // Full description editor
    const fullEditor = new Quill('#fullDescriptionEditor', {
        theme: 'snow',
        placeholder: 'Write complete product details...',
        modules: {
            toolbar: toolbarOptions
        }
    });

    // Load existing content when editing or validation fails
    const shortContent = document.getElementById('shortDescription').value;
    const fullContent = document.getElementById('fullDescription').value;

    if (shortContent) {
        shortEditor.clipboard.dangerouslyPasteHTML(shortContent);
    }

    if (fullContent) {
        fullEditor.clipboard.dangerouslyPasteHTML(fullContent);
    }

    // Save editor HTML into hidden textareas before form submission
    const productForm = document.getElementById('productForm');

    productForm.addEventListener('submit', function () {
        document.getElementById('shortDescription').value =
            shortEditor.root.innerHTML;

        document.getElementById('fullDescription').value =
            fullEditor.root.innerHTML;
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('productType');
    const priceFields = document.getElementById('simplePriceFields');
    const priceInput = document.getElementById('productPrice');

     const manageStock = document.getElementById('manageStock');
    const stockQuantity = document.getElementById('stockQuantity');


       function toggleProductFields() {

        const isSimple = typeSelect.value === 'simple';

        priceFields.classList.toggle('hidden', !isSimple);
        inventoryFields.classList.toggle('hidden', !isSimple);

        priceInput.required = isSimple;
        stockQuantity.required = isSimple;

        manageStock.disabled = !isSimple;
        stockQuantity.disabled = !isSimple;
    }

    typeSelect.addEventListener('change', toggleProductFields);

    toggleProductFields();
});

    function togglePriceFields() {
        const isSimple = typeSelect.value === 'simple';

        priceFields.classList.toggle('hidden', !isSimple);
        priceInput.required = isSimple;
    }

    typeSelect.addEventListener('change', togglePriceFields);
    togglePriceFields();
});
</script>
