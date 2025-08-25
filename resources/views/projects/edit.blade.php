@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit: {{ $project['title'] }}</h1>
    <form action="{{ route('projects.update', $project['id']) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('projects._form', ['isEdit' => true])
    </form>
@endsection