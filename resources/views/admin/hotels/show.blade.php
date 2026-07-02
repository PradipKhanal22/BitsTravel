@extends('admin.layouts.app')

@section('title', 'Hotel Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <nav class="text-sm mb-2">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('admin.hotels.index') }}" class="text-blue-600 hover:underline">Hotels</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">{{ $hotel->name }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Hotel Details</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                @if($hotel->featured_image)
                    <img src="{{ asset('storage/' . $hotel->featured_image) }}" alt="{{ $hotel->name }}" class="w-full h-64 md:h-full object-cover">
                @else
                    <div class="w-full h-64 md:h-96 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                @endif
            </div>
            <div class="md:w-1/2 p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $hotel->name }}</h2>
                <p class="text-gray-600 mb-4">{{ $hotel->destination->name ?? 'N/A' }}</p>
                <div class="text-yellow-500 mb-4">{{ str_repeat('★', $hotel->stars) }}</div>

                <div class="space-y-2 mb-6">
                    <p class="text-sm"><span class="font-medium text-gray-700">Price From:</span> <span class="text-green-600 font-bold">${{ number_format($hotel->price_from, 2) }}</span></p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Status:</span> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $hotel->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $hotel->status ? 'Active' : 'Inactive' }}</span></p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Featured:</span> {{ $hotel->featured ? 'Yes' : 'No' }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Address:</span> {{ $hotel->address ?? 'N/A' }}</p>
                </div>

                @if($hotel->amenities)
                    <div class="mb-4">
                        <h3 class="font-medium text-gray-700 mb-2">Amenities</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $hotel->amenities) as $amenity)
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ trim($amenity) }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex space-x-3">
                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
                    <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this hotel?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        @if($hotel->description)
            <div class="p-6 border-t">
                <h3 class="font-medium text-gray-700 mb-2">Description</h3>
                <p class="text-gray-600">{{ $hotel->description }}</p>
            </div>
        @endif

        @if($hotel->gallery && count($hotel->gallery) > 0)
            <div class="p-6 border-t">
                <h3 class="font-medium text-gray-700 mb-2">Gallery</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($hotel->gallery as $image)
                        <img src="{{ asset('storage/' . $image) }}" alt="Gallery Image" class="h-32 w-full rounded object-cover">
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection