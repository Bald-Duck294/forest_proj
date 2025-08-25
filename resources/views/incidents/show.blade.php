@extends('layouts.app')

@section('title', 'View Incident')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        {{-- Use the formatted_type accessor for the title --}}
        <h1 class="text-3xl font-bold text-gray-800">Incident: {{ $incident->formatted_type }}</h1>
        <a href="{{ route('incidents.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center space-x-2 flex-shrink-0">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Incident List</span>
        </a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                @php
                    // Same logic as the index page to generate a dynamic placeholder
                    $bgColor = 'bg-gray-500';
                    $iconText = 'Incident';
                    if ($incident->type === 'animal_sighting') { $bgColor = 'bg-green-500'; $iconText = 'Sighting'; }
                    if ($incident->type === 'tree_cutting') { $bgColor = 'bg-red-500'; $iconText = 'Cutting'; }
                    if ($incident->type === 'forest_fire') { $bgColor = 'bg-orange-500'; $iconText = 'Fire'; }
                @endphp
                <div class="w-full h-48 {{ $bgColor }} text-white rounded-lg shadow-sm flex items-center justify-center">
                    <span class="font-bold text-3xl text-center leading-tight">{{ $iconText }}</span>
                </div>
            </div>
            <div class="md:col-span-2 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-500 text-sm">Status</h3>
                        <p class="text-lg text-gray-800">{{ ucfirst($incident->status) }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-500 text-sm">Date Reported</h3>
                        <p class="text-lg text-gray-800">{{ $incident->created_at->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-500 text-sm">Beat</h3>
                        {{-- Correctly access the related beat's name --}}
                        <p class="text-lg text-gray-800">{{ $incident->beat->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-500 text-sm">Description</h3>
                    <p class="text-lg text-gray-800">{{ $incident->description ?? 'No details provided.' }}</p>
                </div>
                <div class="pt-4 text-right">
                    <a href="{{ route('incidents.edit', $incident->id) }}" class="bg-yellow-500 text-white py-2 px-6 rounded-lg font-semibold hover:bg-yellow-600">Edit Incident</a>
                </div>
            </div>
        </div>
    </div>
@endsection