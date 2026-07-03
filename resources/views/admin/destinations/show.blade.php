@extends('admin.layouts.app')

@section('title', $destination->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $destination->name }}</h1>
            <nav class="flex mt-1" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li><a href="{{ route('admin.destinations.index') }}" class="hover:text-primary-600">Destinations</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li class="text-gray-800 font-medium">View</li>
                </ol>
            </nav>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.destinations.edit', $destination) }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <a href="{{ route('admin.destinations.index') }}" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Details</h2>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Country</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $destination->country->name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">City</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $destination->city->name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Weather</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $destination->weather ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Best Time to Visit</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $destination->best_time ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Featured</dt>
                        <dd>
                            @if($destination->featured)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-star mr-1"></i> Featured
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Regular</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Status</dt>
                        <dd>
                            @if($destination->status)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i> Inactive
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Created</dt>
                        <dd class="text-sm text-gray-900">{{ $destination->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Last Updated</dt>
                        <dd class="text-sm text-gray-900">{{ $destination->updated_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>

            @if($destination->short_description)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Short Description</h2>
                    <p class="text-gray-600">{{ $destination->short_description }}</p>
                </div>
            @endif

            @if($destination->description)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Full Description</h2>
                    <div class="prose max-w-none text-gray-600">{!! nl2br(e($destination->description)) !!}</div>
                </div>
            @endif

            @if($destination->highlights && count($destination->highlights))
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Highlights</h2>
                    <ul class="space-y-2">
                        @foreach($destination->highlights as $highlight)
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2"></i>
                                <span class="text-gray-600">{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($destination->map_embed)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Map</h2>
                    <div class="aspect-video rounded overflow-hidden">
                        {!! $destination->map_embed !!}
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            @if($destination->image)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Main Image</h2>
                    <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full rounded-lg object-cover">
                </div>
            @endif

            @if($destination->gallery && count($destination->gallery))
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">Gallery ({{ count($destination->gallery) }})</h2>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($destination->gallery as $image)
                            <img src="{{ asset('storage/' . $image) }}" alt="" class="w-full h-24 rounded object-cover">
                        @endforeach
                    </div>
                </div>
            @endif

            @if($destination->meta_title || $destination->meta_description)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-2">SEO</h2>
                    <dl class="space-y-2 text-sm">
                        @if($destination->meta_title)
                            <div>
                                <dt class="text-gray-500">Meta Title</dt>
                                <dd class="text-gray-900">{{ $destination->meta_title }}</dd>
                            </div>
                        @endif
                        @if($destination->meta_description)
                            <div>
                                <dt class="text-gray-500">Meta Description</dt>
                                <dd class="text-gray-900">{{ $destination->meta_description }}</dd>
                            </div>
                        @endif
                        @if($destination->meta_keywords)
                            <div>
                                <dt class="text-gray-500">Keywords</dt>
                                <dd class="text-gray-900">{{ $destination->meta_keywords }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Related</h2>
                <div class="space-y-3">
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 border">
                        <div class="flex items-center">
                            <i class="fas fa-hiking text-purple-500 mr-3"></i>
                            <span class="text-sm font-medium">Tours</span>
                        </div>
                        <span class="text-sm text-gray-500">{{ $destination->tours->count() }}</span>
                    </a>
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 border">
                        <div class="flex items-center">
                            <i class="fas fa-suitcase text-pink-500 mr-3"></i>
                            <span class="text-sm font-medium">Packages</span>
                        </div>
                        <span class="text-sm text-gray-500">{{ $destination->packages->count() }}</span>
                    </a>
                    <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 border">
                        <div class="flex items-center">
                            <i class="fas fa-hotel text-blue-500 mr-3"></i>
                            <span class="text-sm font-medium">Hotels</span>
                        </div>
                        <span class="text-sm text-gray-500">{{ $destination->hotels->count() }}</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Danger Zone</h2>
                <form method="POST" action="{{ route('admin.destinations.destroy', $destination) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="showDeleteModal(this.closest('form'), 'Are you sure you want to delete this destination? This action cannot be undone.')" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-trash mr-1"></i> Delete Destination
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
