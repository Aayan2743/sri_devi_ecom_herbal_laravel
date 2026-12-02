
@extends('admin.layouts.app')

@section('title', 'Add Brand')
@section('page-heading', 'Add Brand')

@section('content')

<div class="max-w-2xl rounded-xl border bg-white p-6 shadow-sm">

    <h2 class="mb-6 text-xl font-bold text-gray-800">
        Create Brand
    </h2>

    <form action="{{ route('admin.brands.store') }}"
        method="POST" enctype="multipart/form-data">

        @include('admin.brands._form')

    </form>

</div>

@endsection
