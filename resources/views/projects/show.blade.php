@extends('layouts.app')

@section('title', 'View Project')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">View: {{ $project['title'] }}</h1>
        <a href="{{ route('projects.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>Back to List</span>
        </a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md space-y-6">
        <div>
            <h3 class="font-semibold text-gray-500 text-sm">Project Name</h3>
            <p class="text-lg text-gray-800">{{ $project['title'] }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="font-semibold text-gray-500 text-sm">Status</h3>
                <p class="text-lg text-gray-800">{{ $project['status'] }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-500 text-sm">Project Type</h3>
                <p class="text-lg text-gray-800">{{ $project['type'] }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-500 text-sm">Start Date</h3>
                <p class="text-lg text-gray-800">{{ \Carbon\Carbon::parse($project['start_date'])->format('d M, Y') }}</p>
            </div>
        </div>
         <div>
            <h3 class="font-semibold text-gray-500 text-sm">Summary / Details</h3>
            <p class="text-lg text-gray-800">{{ $project['summary'] }}</p>
        </div>
        <div class="pt-4 text-center">
             <a href="{{ route('projects.edit', $project['id']) }}" class="bg-yellow-500 text-white py-2 px-6 rounded-lg font-semibold hover:bg-yellow-600">Edit Project</a>
        </div>
    </div>
@endsection