@extends('layouts.app')

@section('title', 'Edit Incident')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit Incident: {{ $incident['title'] }}</h1>
    <form action="{{ route('incidents.update', $incident['id']) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('incidents._form', ['isEdit' => true])
    </form>
@endsection