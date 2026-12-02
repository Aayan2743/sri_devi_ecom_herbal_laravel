@extends('layouts.frontend')

@section('title', 'Sri Devi Herbals')

@section('content')

    @include('components.frontend.carousel')

     @include('components.frontend.categories')

    @include('components.frontend.products') 

    @include('components.frontend.success-story')

@endsection