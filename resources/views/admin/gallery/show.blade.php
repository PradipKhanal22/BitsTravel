@extends('admin.layouts.app')

@section('title', $album->title)

@section('content')
<div class="space-y-6">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.gallery.index') }}" class="hover:text-primary-600">Gallery</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">{{ $album->title }}</span>
        </nav>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">{{ $album->title }}</h1>
            <a href="{{ route('admin.gallery.edit', $album) }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <i class="fas fa-edit mr-2"></i> Edit Album
            </a>
        </div>
    </div>

    <!-- Album Details -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="text-gray-500">Type:</span>
                <span class="ml-2 font-medium">{{ ucfirst($album->type) }}</span>
            </div>
            <div>
                <span class="text-gray-500">Items:</span>
                <span class="ml-2 font-medium">{{ $album->items->count() }}</span>
            </div>
            <div>
                <span class="text-gray-500">Created:</span>
                <span class="ml-2 font-medium">{{ $album->created_at->format('M d, Y') }}</span>
            </div>
        </div>
        @if($album->description)
            <div class="mt-4 pt-4 border-t">
                <span class="text-gray-500 text-sm">Description:</span>
                <p class="mt-1 text-gray-800">{{ $album->description }}</p>
            </div>
        @endif
    </div>

    <!-- Items Grid -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Album Items</h2>
        @if($album->items->count())
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($album->items as $item)
                    <div class="relative group">
                        <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                            @if($item->type == 'video')
                                <video src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover"></video>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="bg-black bg-opacity-50 rounded-full p-2">
                                        <i class="fas fa-play text-white"></i>
                                    </div>
                                </div>
                            @else
                                <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->caption }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        @if($item->caption)
                            <p class="text-xs text-gray-500 mt-1 truncate">{{ $item->caption }}</p>
                        @endif
                        <form method="POST" action="{{ route('admin.gallery.items.destroy', [$album, $item]) }}"
                            class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="showDeleteModal(this.closest('form'), 'Are you sure you want to delete this item?')" class="bg-red-600 hover:bg-red-700 text-white rounded-full w-7 h-7 flex items-center justify-center text-xs shadow">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No items in this album yet.</p>
        @endif
    </div>

    <div class="flex items-center space-x-3">
        <a href="{{ route('admin.gallery.index') }}" class="text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-1"></i> Back to Albums</a>
    </div>
</div>
@endsection
