@extends('layouts.app')

@section('title', 'Add New Asset')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Add New Asset</h1>
    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
        @include('assets._form')
    </form>
@endsection