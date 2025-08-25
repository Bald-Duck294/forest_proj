@extends('layouts.app')

@section('title', 'Create New Project')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Create New Project</h1>
    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @include('projects._form')
    </form>
@endsection