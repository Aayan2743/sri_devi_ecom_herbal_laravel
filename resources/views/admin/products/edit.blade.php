
@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-heading', 'Edit Product')

@section('content')

<div class="space-y-5">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Edit Product</h2>
        <p class="mt-1 text-sm text-gray-500">
            Update {{ $product->name }}.
        </p>
    </div>

    <form id="productForm" action="{{ route('admin.products.update', $product) }}" method="POST">
        @include('admin.products._form', ['product' => $product])
    </form>
</div>

@endsection
