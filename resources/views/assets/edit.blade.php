@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit Asset: {{ $asset['name'] }}</h1>
    <form action="{{ route('assets.update', $asset['id']) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('assets._form', ['isEdit' => true])
    </form>
@endsection