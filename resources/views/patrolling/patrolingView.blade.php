@extends('layouts.app')

@section('title', 'Patrolling Status')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Patrolling Status</h1>
        {{-- This button now links to our create route --}}
        {{-- <a href="{{ route('patrolling.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-semibold flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Add New</span>
        </a> --}}
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Sr No</th>
                        <th scope="col" class="px-6 py-3">Date & Time</th>
                        <th scope="col" class="px-6 py-3">Officer Name</th>
                        <th scope="col" class="px-6 py-3">KMs Travelled</th>
                        <th scope="col" class="px-6 py-3">Type</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Beat</th>
                        <th scope="col" class="px-6 py-3">Range</th>
                        <th scope="col" class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                {{-- inside resources/views/patrolling/patrolingView.blade.php --}}

                <tbody>
                    @forelse($patrols as $patrol)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($patrol->started_at)->format('Y-m-d h:i A') }}</td>
                            <td class="px-6 py-4">{{ $patrol->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">N/A</td> {{-- KMs travelled requires calculation from geojson --}}
                            <td class="px-6 py-4">{{ $patrol->patrol_type }}</td> {{-- Using our custom accessor --}}
                            <td class="px-6 py-4">
                                <span
                                    class="font-semibold {{ $patrol->status === 'Completed' ? 'text-green-700' : 'text-blue-700' }}">
                                    {{ $patrol->status }} {{-- Using our custom accessor --}}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $patrol->beat->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $patrol->beat->range->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800"><i class="fas fa-eye"></i></button>
                                    {{-- Edit and Delete buttons remain hidden --}}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No patrol records found in the database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection