
@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-heading', 'Add Product')

@section('content')

<div class="space-y-5">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Create Product</h2>
        <p class="mt-1 text-sm text-gray-500">
            Add a new product to your store.
        </p>
    </div>

    <form id="productForm" action="{{ route('admin.products.store') }}" method="POST">
        @include('admin.products._form')
    </form>
</div>

@endsection
