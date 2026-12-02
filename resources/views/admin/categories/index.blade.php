
@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-heading', 'Category Management')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Categories</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage your product categories and subcategories.
            </p>
        </div>

        {{-- <button type="button" onclick="openCategoryModal()"
            class="bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg text-sm">
            + Add Category
        </button> --}}

        <div class="flex flex-wrap gap-2">

    {{-- Bulk Upload --}}
    <form action="{{ route('admin.categories.bulk-upload') }}"
          method="POST"
          enctype="multipart/form-data"
          class="flex flex-wrap items-center gap-2">

        @csrf

        <input type="file"
               name="csv_file"
               id="categoryCsv"
               accept=".csv,text/csv"
               required
               class="hidden"
               onchange="document.getElementById('bulkUploadButton').disabled = !this.files.length">

        <button type="button"
                onclick="document.getElementById('categoryCsv').click()"
                class="rounded-lg border border-green-700 px-4 py-2.5 text-sm text-green-700 hover:bg-green-50">
            <icon name="file-spreadsheet" /> Choose CSV
        </button>

        <button type="submit"
                id="bulkUploadButton"
                disabled
                class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
            Import Categories
        </button>
    </form>

    <button type="button"
            onclick="openCategoryModal()"
            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm text-white hover:bg-green-800">
        + Add Category
    </button>
</div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-3 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Category table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">All Categories</h3>
            <span class="text-sm text-gray-500">
                {{ $categories->total() }} categories
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
               <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">Image</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Display Order</th>
                        <th class="px-5 py-4">Parent Category</th>
                        <th class="px-5 py-4">Subcategories</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($categories as $category)
                       
<tr class="hover:bg-gray-50">

    {{-- Category Image --}}
    <td class="px-5 py-4">
        <div class="h-12 w-12 overflow-hidden rounded-lg border bg-gray-50">
            @if($category->image)
                <img
                    src="{{ asset('storage/' . $category->image) }}"
                    alt="{{ $category->name }}"
                    class="h-[120px] w-[120px] object-cover rounded-lg"
                    loading="lazy"
                >
            @else
                <div class="flex h-full items-center justify-center text-xl">
                    📁
                </div>
            @endif
        </div>
    </td>

    {{-- Category Name --}}
    <td class="px-5 py-4">
        <p class="font-semibold text-gray-800">
            {{ $category->name }}
        </p>
        <p class="text-xs text-gray-400">
            /{{ $category->slug }}
        </p>
    </td>

    {{-- Display Order --}}
    <td class="px-5 py-4">
        <span class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700">
            {{ $category->sort_order ?? 0 }}
        </span>
    </td>

    {{-- Parent Category --}}
    <td class="px-5 py-4 text-gray-500">
        {{ $category->parent?->name ?? 'Main Category' }}
    </td>

    {{-- Subcategories Count --}}
    <td class="px-5 py-4">
        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
            {{ $category->children_count }}
        </span>
    </td>

    {{-- Status --}}
    <td class="px-5 py-4">
        @if($category->is_active)
            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs text-green-700">
                Active
            </span>
        @else
            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs text-gray-600">
                Inactive
            </span>
        @endif
    </td>

    {{-- Actions --}}
    <td class="px-5 py-4">
        <div class="flex justify-end gap-2">

            {{-- Edit --}}
            <button
                type="button"
                onclick="editCategory({{ Js::from([
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent_id' => $category->parent_id,
                    'description' => $category->description,
                    'is_active' => (bool) $category->is_active,
                    'sort_order' => $category->sort_order,
                    'image' => $category->image
                        ? asset('storage/' . $category->image)
                        : null,
                ]) }})"
                class="rounded-lg p-2 text-blue-600 hover:bg-blue-50"
                title="Edit Category">
                ✏️
            </button>

            {{-- Delete --}}
            <form
                method="POST"
                action="{{ route('admin.categories.destroy', $category) }}"
                data-confirm="Are you sure you want to delete {{ $category->name }}?">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-lg p-2 text-red-600 hover:bg-red-50"
                    title="Delete Category">
                    🗑️
                </button>
            </form>

        </div>
    </td>

</tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-500">
                                No categories found. Add your first category.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $categories->links() }}
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}

<div id="categoryModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-3 sm:p-4">

    <div class="flex max-h-[90dvh] w-full max-w-lg flex-col overflow-hidden rounded-xl bg-white shadow-xl">

        {{-- Header --}}
        <div class="flex shrink-0 items-center justify-between border-b px-5 py-3">
            <div>
                <h3 id="modalTitle" class="text-lg font-bold text-gray-800">
                    Add Category
                </h3>
                <p class="mt-1 text-xs text-gray-500">
                    Create a main category or optional subcategory.
                </p>
            </div>

            <button type="button" onclick="closeCategoryModal()"
                class="text-2xl text-gray-400 hover:text-gray-800">
                &times;
            </button>
        </div>

        {{-- Form --}}
        <form id="categoryForm"
              method="POST"
              action="{{ route('admin.categories.store') }}"
              enctype="multipart/form-data"
              class="flex min-h-0 flex-1 flex-col">

            @csrf
            <div id="methodField"></div>

            {{-- Scrollable form fields --}}
            <div class="min-h-0 flex-1 space-y-3 overflow-y-auto px-5 py-4">

                {{-- Category name --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Category Name *
                    </label>
                    <input type="text" name="name" id="categoryName"
                        required maxlength="150"
                        placeholder="Example: Hair Care"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-green-600">
                </div>

                {{-- Parent category --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Parent Category
                        <span class="font-normal text-gray-400">(Optional)</span>
                    </label>

                    <select name="parent_id" id="parentCategory"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-green-600">
                        <option value="">None - Main Category</option>

                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}">
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="mt-1 text-xs text-gray-400">
                        Leave empty to create a main category.
                    </p>
                </div>

                {{-- Category Image --}}
                <x-admin.image-editor
                    name="image"
                    label="Category Image"
                    :value="$editCategory?->image"
                    :aspect-ratio="1"
                    help="Square image recommended. JPG, PNG or WebP. Maximum 5 MB."
                />

                {{-- Display Order --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Display Order
                    </label>

                    <input type="number"
                        name="sort_order"
                        id="categorySortOrder"
                        min="0"
                        value="0"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-green-600">

                    <p class="mt-1 text-xs text-gray-400">
                        Lower numbers appear first.
                    </p>
                </div>

                {{-- Description --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Description
                    </label>
                    <textarea name="description" id="categoryDescription"
                        rows="2"
                        placeholder="Enter category description..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 outline-none focus:ring-2 focus:ring-green-600"></textarea>
                </div>

                {{-- Status --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1"
                        id="categoryStatus" checked
                        class="h-4 w-4 accent-green-700">

                    <label for="categoryStatus" class="text-sm text-gray-700">
                        Active category
                    </label>
                </div>

            </div>

            {{-- Fixed footer --}}
            <div class="flex shrink-0 justify-end gap-3 border-t bg-gray-50 px-5 py-3">
                <button type="button" onclick="closeCategoryModal()"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-gray-600">
                    Cancel
                </button>

                <button type="submit" id="submitButton"
                    class="rounded-lg bg-green-700 px-5 py-2 text-white hover:bg-green-800">
                    Save Category
                </button>
            </div>

        </form>
    </div>
</div>



<script>

    
@if(session('import_summary'))
    document.addEventListener('DOMContentLoaded', function () {

        const result = @js(session('import_summary'));

        let errorHtml = '';

        if (result.errors.length > 0) {

            errorHtml = '<div style="text-align:left;max-height:200px;overflow:auto;margin-top:15px;">';

            result.errors.forEach(function(error) {
                const safeError = escapeHtml(error);
                errorHtml += '<p style="margin-bottom:8px;">• ' + safeError + '</p>';
            });

            errorHtml += '</div>';
        }

        Swal.fire({
            icon: result.failed > 0 ? 'warning' : 'success',
            title: 'Category Import Completed',
            html:
                '<p>Successfully imported: <strong>' + result.created + '</strong></p>' +
                '<p>Failed rows: <strong>' + result.failed + '</strong></p>' +
                errorHtml,
            confirmButtonColor: '#15803d',
            width: '600px'
        });

    });

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value;
        return element.innerHTML;
    }
@endif



    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');

    const storeUrl = @json(route('admin.categories.store'));
    const updateUrl = @json(route('admin.categories.update', ['category' => '__ID__']));

   function openCategoryModal() {
    form.reset();

    // Clear previous category image
    const preview = document.querySelector('[data-image-preview]');
    const placeholder = document.querySelector('[data-image-placeholder]');
    const output = document.querySelector('[data-image-output]');
    const input = document.querySelector('[data-image-input]');

    if (preview) {
        preview.src = '';
        preview.classList.add('hidden');
    }

    if (placeholder) {
        placeholder.classList.remove('hidden');
    }

    if (output) output.value = '';
    if (input) input.value = '';

    form.action = storeUrl;

    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').textContent = 'Add Category';
    document.getElementById('submitButton').textContent = 'Save Category';
    document.getElementById('categoryStatus').checked = true;
    document.getElementById('categorySortOrder').value = 0;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

   function editCategory(category) {

    form.action = updateUrl.replace('__ID__', category.id);

    document.getElementById('methodField').innerHTML =
        '<input type="hidden" name="_method" value="PUT">';

    // Same fields as Add Category
    document.getElementById('categoryName').value = category.name || '';
    document.getElementById('parentCategory').value = category.parent_id ?? '';
    document.getElementById('categoryDescription').value = category.description ?? '';
    document.getElementById('categoryStatus').checked = Boolean(category.is_active);
    document.getElementById('categorySortOrder').value = category.sort_order ?? 0;

    // Existing image
    const preview = document.querySelector('[data-image-preview]');
    const placeholder = document.querySelector('[data-image-placeholder]');
    const output = document.querySelector('[data-image-output]');
    const input = document.querySelector('[data-image-input]');

    if (category.image) {
        preview.src = category.image;
        preview.classList.remove('hidden');
        placeholder?.classList.add('hidden');
    } else {
        if (preview) {
            preview.src = '';
            preview.classList.add('hidden');
        }

        placeholder?.classList.remove('hidden');
    }

    if (output) output.value = '';
    if (input) input.value = '';

    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('submitButton').textContent = 'Update Category';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}


  

    function closeCategoryModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeCategoryModal();
        }
    });

    // Reopen modal if validation fails
    @if($errors->any())
        openCategoryModal();
    @endif

    // Open edit modal after redirect
@if($editCategory)
    document.addEventListener('DOMContentLoaded', function () {
        const category = {
            id: @js($editCategory->id),
            name: @js($editCategory->name),
            parent_id: @js($editCategory->parent_id),
            description: @js($editCategory->description),
            is_active: @js((bool) $editCategory->is_active),
            sort_order: @js($editCategory->sort_order),
            image: @js($editCategory->image
                ? asset('storage/' . $editCategory->image)
                : null),
        };

        editCategory(category);
    });
@endif
</script>

@endsection
