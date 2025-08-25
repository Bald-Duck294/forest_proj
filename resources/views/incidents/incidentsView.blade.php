@extends('layouts.app')

@section('title', 'Incidents')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Incidents</h1>
        {{-- "Add New" button remains hidden as requested --}}
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 space-y-4">
        @forelse ($incidents as $incident)
            @php
                // Logic to generate a dynamic placeholder based on incident type
                $bgColor = 'bg-gray-500';
                $iconText = 'Incident';
                if ($incident->type === 'animal_sighting') { $bgColor = 'bg-green-500'; $iconText = 'Sighting'; }
                if ($incident->type === 'tree_cutting') { $bgColor = 'bg-red-500'; $iconText = 'Cutting'; }
                if ($incident->type === 'forest_fire') { $bgColor = 'bg-orange-500'; $iconText = 'Fire'; }
            @endphp
            <div class="border rounded-lg p-4 flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
                {{-- Dynamic Placeholder Image --}}
                <div class="w-20 h-20 {{ $bgColor }} text-white flex-shrink-0 rounded-md flex items-center justify-center">
                    <span class="font-bold text-center leading-tight">{{ $iconText }}</span>
                </div>
                
                <div class="flex-grow">
                    {{-- Using our custom accessor for the title --}}
                    <h3 class="font-bold text-lg text-gray-800">{{ $incident->formatted_type }}</h3>
                    <p class="text-sm text-gray-500">Status: <span class="font-semibold">{{ ucfirst($incident->status) }}</span></p>
                    <p class="text-sm text-gray-500">Date: {{ $incident->created_at->format('Y-m-d') }}</p>
                    <p class="text-sm text-gray-500">Beat: {{ $incident->beat->name ?? 'N/A' }}</p>
                </div>
                <div class="flex items-center space-x-3 self-end sm:self-center">
                    <a href="{{ route('incidents.show', $incident->id) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                    {{-- <a href="{{ route('incidents.edit', $incident->id) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a> --}}
                    {{-- Delete form remains hidden --}}
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">No incidents found in the database.</p>
        @endforelse
    </div>
@endsection