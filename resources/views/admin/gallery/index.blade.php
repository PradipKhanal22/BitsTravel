@extends('admin.layouts.app')

@section('title', 'Gallery Albums')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-sm text-gray-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">Gallery</span>
            </nav>
            <h1 class="text-2xl font-bold text-gray-800">Gallery Albums</h1>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
            <i class="fas fa-plus mr-2"></i> Create Album
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($albums as $album)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="h-48 bg-gray-200">
                    @if($album->cover_image)
                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <i class="fas fa-images text-4xl"></i>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-gray-800">{{ $album->title }}</h3>
                        <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800">{{ $album->type }}</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-3">{{ Str::limit($album->description, 80) }}</p>
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-images mr-1"></i> {{ $album->items_count ?? $album->items->count() }} items</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.gallery.show', $album) }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a href="{{ route('admin.gallery.edit', $album) }}" class="flex-1 text-center bg-primary-100 hover:bg-primary-200 text-primary-700 px-3 py-2 rounded-lg text-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $album) }}" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow p-8 text-center text-gray-500">
                No albums found. <a href="{{ route('admin.gallery.create') }}" class="text-primary-600 hover:underline">Create one</a>.
            </div>
        @endforelse
    </div>

    <div class="">{{ $albums->links() }}</div>
</div>
@endsection
