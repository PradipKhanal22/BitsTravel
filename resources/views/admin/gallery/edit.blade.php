@extends('admin.layouts.app')

@section('title', 'Edit Gallery Album')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.gallery.index') }}" class="hover:text-primary-600">Gallery</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">Edit Album</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-800">Edit Gallery Album</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.gallery.update', $album) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-600">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $album->title) }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="4"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description', $album->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" id="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <option value="photo" {{ old('type', $album->type) == 'photo' ? 'selected' : '' }}>Photo</option>
                    <option value="video" {{ old('type', $album->type) == 'video' ? 'selected' : '' }}>Video</option>
                    <option value="mixed" {{ old('type', $album->type) == 'mixed' ? 'selected' : '' }}>Mixed</option>
                </select>
            </div>

            <div>
                <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
                @if($album->cover_image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="" class="h-20 rounded">
                    </div>
                @endif
                <input type="file" name="cover_image" id="cover_image" accept="image/*"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
        </div>

        <div>
            <label for="files" class="block text-sm font-medium text-gray-700 mb-1">Add More Files</label>
            <input type="file" name="files[]" id="files" multiple
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
            <p class="text-xs text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple files. Existing items will be preserved.</p>
        </div>

        <div class="flex items-center space-x-3">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">Update Album</button>
            <a href="{{ route('admin.gallery.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection
