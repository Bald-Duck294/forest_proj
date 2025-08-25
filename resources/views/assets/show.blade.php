@extends('layouts.app')

@section('title', 'View Asset')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ $asset['name'] }}</h1>
        <a href="{{ route('assets.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Asset List</span>
        </a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                <img src="{{ $asset['photo'] }}" alt="{{ $asset['name'] }}" class="w-full h-auto rounded-lg shadow-sm">
            </div>
            <div class="md:col-span-2 space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-500 text-sm">Category</h3>
                    <p class="text-lg text-gray-800">{{ $asset['category'] }}</p>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-500 text-sm">Condition</h3>
                        <p class="text-lg text-gray-800">{{ $asset['condition'] }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-500 text-sm">Year of Establishment</h3>
                        <p class="text-lg text-gray-800">{{ $asset['year'] }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-500 text-sm">Description</h3>
                    <p class="text-lg text-gray-800">{{ $asset['description'] }}</p>
                </div>
                <div class="pt-4 text-right">
                    <a href="{{ route('assets.edit', $asset['id']) }}" class="bg-yellow-500 text-white py-2 px-6 rounded-lg font-semibold hover:bg-yellow-600">Edit Asset</a>
                </div>
            </div>
        </div>
    </div>
@endsection