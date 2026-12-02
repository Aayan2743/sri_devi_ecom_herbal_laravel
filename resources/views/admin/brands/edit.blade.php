
@extends('admin.layouts.app')

@section('title', 'Edit Brand')
@section('page-heading', 'Edit Brand')

@section('content')

<div class="max-w-2xl rounded-xl border bg-white p-6 shadow-sm">

    <h2 class="mb-6 text-xl font-bold text-gray-800">
        Edit Brand: {{ $brand->name }}
    </h2>

    <form action="{{ route('admin.brands.update', $brand) }}"
        method="POST" enctype="multipart/form-data">

        @include('admin.brands._form', ['brand' => $brand])

    </form>

</div>

@endsection
