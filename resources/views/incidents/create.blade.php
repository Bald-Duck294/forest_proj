@extends('layouts.app')

@section('title', 'Create New Incident')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Report New Incident</h1>
    <form action="{{ route('incidents.store') }}" method="POST" enctype="multipart/form-data">
        @include('incidents._form')
    </form>
@endsection