@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Projects</h1>
        <a href="{{ route('projects.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-semibold flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Add New</span>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 space-y-4">
        @forelse ($projects as $project)
            <div class="border rounded-lg p-4 flex items-center space-x-4">
                <img src="{{ $project['image'] }}" alt="Project" class="w-20 h-20 object-cover rounded-md flex-shrink-0">
                <div class="flex-grow">
                    <h3 class="font-bold text-lg text-gray-800">{{ $project['title'] }}</h3>
                    <p class="text-sm text-gray-500">Status: <span class="font-semibold">{{ $project['status'] }}</span></p>
                    <p class="text-sm text-gray-500">Lead: {{ $project['lead'] }}</p>
                    <p class="text-sm text-gray-500">Range: {{ $project['range'] }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('projects.show', $project['id']) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('projects.edit', $project['id']) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('projects.destroy', $project['id']) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" title="Delete"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No projects found.</p>
        @endforelse
    </div>
@endsection 