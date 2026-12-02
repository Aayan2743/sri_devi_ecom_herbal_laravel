
@extends('admin.layouts.app')

@section('title', 'Attributes')
@section('page-heading', 'Attribute Management')

@section('content')

<div class="space-y-6">

    {{-- Page heading --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Attributes</h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage product attributes and their available values.
            </p>
        </div>

        <a href="{{ route('admin.attributes.create') }}"
            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm text-white hover:bg-green-800">
            + Add Attribute
        </a>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.attributes.index') }}"
        class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ $search }}"
            placeholder="Search attributes..."
            class="w-full max-w-sm rounded-lg border px-4 py-2.5">

        <button type="submit"
            class="rounded-lg bg-gray-800 px-5 py-2.5 text-white">
            Search
        </button>

        @if($search)
            <a href="{{ route('admin.attributes.index') }}"
                class="rounded-lg border px-5 py-2.5 text-gray-600">
                Clear
            </a>
        @endif
    </form>

    {{-- Attributes --}}
    <div class="space-y-4">

        @forelse($attributes as $attribute)

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                {{-- Attribute heading --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b bg-gray-50 p-4">

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-gray-800">
                                {{ $attribute->name }}
                            </h3>

                            <span class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-700">
                                {{ ucfirst($attribute->input_type) }}
                            </span>

                            @if($attribute->is_variant)
                                <span class="rounded bg-purple-100 px-2 py-1 text-xs text-purple-700">
                                    Product Variation
                                </span>
                            @endif

                            @if($attribute->is_active)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded bg-gray-200 px-2 py-1 text-xs text-gray-600">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-xs text-gray-400">
                            Slug: {{ $attribute->slug }}
                            · {{ $attribute->values->count() }} values
                        </p>
                    </div>

                    <div class="flex items-center gap-2">

                        <a href="{{ route('admin.attributes.edit', $attribute) }}"
                            class="rounded-lg border px-3 py-2 text-sm text-blue-600 hover:bg-blue-50">
                            Edit
                        </a>

                        <form method="POST"
                            action="{{ route('admin.attributes.destroy', $attribute) }}"
                            data-confirm="Delete {{ $attribute->name }} and all its values?">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="rounded-lg border px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>

                {{-- Attribute values --}}
                <div class="space-y-3 p-4">

                    <h4 class="text-sm font-semibold text-gray-700">
                        Attribute Values
                    </h4>

                    @forelse($attribute->values as $value)

                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-3">

                            <div class="flex items-center gap-3">
                                @if($attribute->input_type === 'color')
                                    <span class="h-6 w-6 rounded-full border"
                                        style="background-color: {{ $value->value }}"></span>
                                @endif

                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $value->value }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Order: {{ $value->sort_order }}
                                        · {{ $value->is_active ? 'Active' : 'Inactive' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">

                                <form method="POST"
                                    action="{{ route('admin.attributes.values.update', [$attribute, $value]) }}"
                                    class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="value"
                                        value="{{ $value->value }}"
                                        required maxlength="150"
                                        class="w-32 rounded border px-2 py-1.5 text-sm">

                                    <input type="number" name="sort_order"
                                        value="{{ $value->sort_order }}"
                                        min="0"
                                        class="w-16 rounded border px-2 py-1.5 text-sm">

                                    <button type="submit"
                                        class="rounded bg-blue-600 px-3 py-1.5 text-xs text-white">
                                        Update
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('admin.attributes.values.destroy', [$attribute, $value]) }}"
                                    data-confirm="Delete value {{ $value->value }}?">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded bg-red-50 px-3 py-1.5 text-xs text-red-600">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>

                    @empty
                        <p class="rounded-lg bg-gray-50 p-3 text-sm text-gray-500">
                            No values added yet.
                        </p>
                    @endforelse

                    {{-- Add value --}}
                    <form method="POST"
                        action="{{ route('admin.attributes.values.store', $attribute) }}"
                        class="flex flex-wrap items-center gap-2 border-t pt-4">
                        @csrf

                        <input type="text" name="value"
                            placeholder="Enter new value"
                            required maxlength="150"
                            class="min-w-0 flex-1 rounded-lg border px-3 py-2 text-sm">

                        <input type="number" name="sort_order"
                            placeholder="Order" min="0" value="0"
                            class="w-24 rounded-lg border px-3 py-2 text-sm">

                        <button type="submit"
                            class="rounded-lg bg-green-700 px-4 py-2 text-sm text-white hover:bg-green-800">
                            + Add Value
                        </button>
                    </form>

                </div>
            </div>

        @empty

            <div class="rounded-xl border bg-white p-10 text-center text-gray-500">
                No attributes found. Create your first attribute.
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div>
        {{ $attributes->links() }}
    </div>

</div>

@endsection
