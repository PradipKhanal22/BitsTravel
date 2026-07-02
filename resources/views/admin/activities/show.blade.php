@extends('admin.layouts.app')

@section('title', 'Activity Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <nav class="text-sm mb-2">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('admin.activities.index') }}" class="text-blue-600 hover:underline">Activities</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">{{ $activity->title }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Activity Details</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3">
                @if($activity->image)
                    <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="w-full h-64 md:h-full object-cover">
                @else
                    <div class="w-full h-64 md:h-96 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                @endif
            </div>
            <div class="md:w-2/3 p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $activity->title }}</h2>
                <p class="text-gray-600 mb-4">{{ $activity->destination->name ?? 'N/A' }}</p>

                <div class="space-y-2 mb-6">
                    <p class="text-sm"><span class="font-medium text-gray-700">Duration:</span> {{ $activity->duration ?? 'N/A' }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Price:</span> <span class="text-green-600 font-bold">${{ number_format($activity->price, 2) }}</span></p>
                    @if($activity->sale_price)
                        <p class="text-sm"><span class="font-medium text-gray-700">Sale Price:</span> <span class="text-red-600 font-bold">${{ number_format($activity->sale_price, 2) }}</span></p>
                    @endif
                    <p class="text-sm"><span class="font-medium text-gray-700">Status:</span> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $activity->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $activity->status ? 'Active' : 'Inactive' }}</span></p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Featured:</span> {{ $activity->featured ? 'Yes' : 'No' }}</p>
                </div>

                <div class="flex space-x-3">
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                    <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        @if($activity->description)
            <div class="p-6 border-t">
                <h3 class="font-medium text-gray-700 mb-2">Description</h3>
                <p class="text-gray-600">{{ $activity->description }}</p>
            </div>
        @endif
    </div>
</div>
@endsection