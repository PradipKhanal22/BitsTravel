@extends('admin.layouts.app')

@section('title', 'Edit Destination')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Destination</h1>
            <nav class="flex mt-1" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li><a href="{{ route('admin.destinations.index') }}" class="hover:text-primary-600">Destinations</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li class="text-gray-800 font-medium">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.destinations.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-1"></i> Back to List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="country_id" class="block text-sm font-medium text-gray-700 mb-1">Country <span class="text-red-500">*</span></label>
                    <select name="country_id" id="country_id" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('country_id') border-red-500 @enderror">
                        <option value="">Select Country</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ old('country_id', $destination->country_id) == $country->id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city_id" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                    <select name="city_id" id="city_id"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('city_id') border-red-500 @enderror">
                        <option value="">Select City</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ old('city_id', $destination->city_id) == $city->id ? 'selected' : '' }}>
                                {{ $city->name }} ({{ $city->country->name ?? '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('city_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Destination Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $destination->name) }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-500 @enderror"
                        placeholder="e.g. Pokhara Valley">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Main Image</label>
                    @if($destination->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-24 h-16 rounded object-cover">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gallery" class="block text-sm font-medium text-gray-700 mb-1">Add More Gallery Images</label>
                    @if($destination->gallery && count($destination->gallery))
                        <div class="flex flex-wrap gap-2 mb-2">
                            @foreach($destination->gallery as $galleryImage)
                                <img src="{{ asset('storage/' . $galleryImage) }}" class="w-16 h-12 rounded object-cover">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery[]" id="gallery" accept="image/*" multiple
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('gallery') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Existing gallery images will be preserved. Select new images to add.</p>
                    @error('gallery')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
                    <textarea name="short_description" id="short_description" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('short_description') border-red-500 @enderror"
                        placeholder="Brief description for listings...">{{ old('short_description', $destination->short_description) }}</textarea>
                    @error('short_description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Full Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('description') border-red-500 @enderror"
                        placeholder="Detailed description...">{{ old('description', $destination->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="highlights" class="block text-sm font-medium text-gray-700 mb-1">Highlights</label>
                    <textarea name="highlights" id="highlights" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('highlights') border-red-500 @enderror"
                        placeholder="One highlight per line...">{{ is_array(old('highlights', $destination->highlights)) ? implode("\n", old('highlights', $destination->highlights)) : old('highlights', $destination->highlights) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Enter one highlight per line. Will be stored as JSON array.</p>
                    @error('highlights')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="weather" class="block text-sm font-medium text-gray-700 mb-1">Weather Info</label>
                    <input type="text" name="weather" id="weather" value="{{ old('weather', $destination->weather) }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('weather') border-red-500 @enderror"
                        placeholder="e.g. Pleasant year-round">
                    @error('weather')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="best_time" class="block text-sm font-medium text-gray-700 mb-1">Best Time to Visit</label>
                    <input type="text" name="best_time" id="best_time" value="{{ old('best_time', $destination->best_time) }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('best_time') border-red-500 @enderror"
                        placeholder="e.g. March to May, September to November">
                    @error('best_time')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="map_embed" class="block text-sm font-medium text-gray-700 mb-1">Map Embed Code</label>
                    <textarea name="map_embed" id="map_embed" rows="3"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('map_embed') border-red-500 @enderror"
                        placeholder="Paste Google Maps iframe embed code here...">{{ old('map_embed', $destination->map_embed) }}</textarea>
                    @error('map_embed')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Featured</label>
                    <label class="flex items-center space-x-3 mt-2">
                        <input type="hidden" name="featured" value="0">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $destination->featured) ? 'checked' : '' }}
                            class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="text-sm text-gray-600">Mark as Featured</span>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <label class="flex items-center space-x-3 mt-2">
                        <input type="hidden" name="status" value="0">
                        <input type="checkbox" name="status" value="1" {{ old('status', $destination->status) ? 'checked' : '' }}
                            class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="text-sm text-gray-600">Active</span>
                    </label>
                </div>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">SEO Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $destination->meta_title) }}"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('meta_title') border-red-500 @enderror"
                            placeholder="SEO title for search engines">
                        @error('meta_title')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" rows="2"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('meta_description') border-red-500 @enderror"
                            placeholder="SEO description for search engines">{{ old('meta_description', $destination->meta_description) }}</textarea>
                        @error('meta_description')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                        <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $destination->meta_keywords) }}"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('meta_keywords') border-red-500 @enderror"
                            placeholder="Comma-separated keywords">
                        @error('meta_keywords')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="canonical_url" class="block text-sm font-medium text-gray-700 mb-1">Canonical URL</label>
                        <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $destination->canonical_url) }}"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('canonical_url') border-red-500 @enderror"
                            placeholder="https://example.com/destination">
                        @error('canonical_url')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center space-x-3">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-save mr-1"></i> Update Destination
            </button>
            <a href="{{ route('admin.destinations.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
