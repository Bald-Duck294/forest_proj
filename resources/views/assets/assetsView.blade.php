@extends('layouts.app')

@section('title', 'Asset Management')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Asset Management</h1>
        <a href="{{ route('assets.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-semibold flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Add New Asset</span>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Asset Name / ID</th>
                        <th scope="col" class="px-6 py-3">Category</th>
                        <th scope="col" class="px-6 py-3">Condition</th>
                        <th scope="col" class="px-6 py-3">Year</th>
                        <th scope="col" class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $asset['name'] }}</td>
                            <td class="px-6 py-4">{{ $asset['category'] }}</td>
                            <td class="px-6 py-4">{{ $asset['condition'] }}</td>
                            <td class="px-6 py-4">{{ $asset['year'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-4">
                                    <a href="{{ route('assets.show', $asset['id']) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('assets.edit', $asset['id']) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a>
                                    {{-- Delete is hidden via comments for now, as requested --}}
                                    {{-- <form action="{{ route('assets.destroy', $asset['id']) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form> --}}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">No assets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection