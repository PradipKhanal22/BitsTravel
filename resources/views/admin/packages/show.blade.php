@extends('admin.layouts.app')

@section('title', $package->title)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $package->title }}</h1>
            <nav class="flex mt-2 text-sm text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.packages.index') }}" class="hover:text-primary-600">Packages</a>
                <span class="mx-2">/</span>
                <span>{{ $package->title }}</span>
            </nav>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.packages.edit', $package) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <a href="{{ route('admin.packages.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Details</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Destination</p>
                        <p class="font-medium">{{ $package->destination->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Duration</p>
                        <p class="font-medium">{{ $package->duration_days }}D / {{ $package->duration_nights }}N</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Hotel</p>
                        <p class="font-medium">{{ $package->hotel ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Meals</p>
                        <p class="font-medium">{{ $package->meals ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Transportation</p>
                        <p class="font-medium">{{ $package->transportation ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span class="px-2 py-1 text-xs rounded-full {{ $package->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($package->status) }}
                        </span>
                    </div>
                </div>
            </div>

            @if($package->description)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Description</h2>
                    <p class="text-gray-600 whitespace-pre-line">{{ $package->description }}</p>
                </div>
            @endif

            @if($package->itinerary)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Itinerary</h2>
                    <div class="text-gray-600 whitespace-pre-line">{{ $package->itinerary }}</div>
                </div>
            @endif

            @if($package->includes || $package->excludes)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Includes & Excludes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($package->includes)
                            <div>
                                <h3 class="font-medium text-green-700 mb-2"><i class="fas fa-check-circle mr-2"></i>Includes</h3>
                                <ul class="space-y-1">
                                    @foreach(explode("\n", $package->includes) as $item)
                                        @if(trim($item))
                                            <li class="text-sm text-gray-600">• {{ trim($item) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if($package->excludes)
                            <div>
                                <h3 class="font-medium text-red-700 mb-2"><i class="fas fa-times-circle mr-2"></i>Excludes</h3>
                                <ul class="space-y-1">
                                    @foreach(explode("\n", $package->excludes) as $item)
                                        @if(trim($item))
                                            <li class="text-sm text-gray-600">• {{ trim($item) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if($package->gallery && count($package->gallery) > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($package->gallery as $image)
                            <img src="{{ asset('storage/' . $image) }}" alt="" class="w-full h-32 rounded-lg object-cover">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Pricing</h2>
                <div class="space-y-2">
                    <div>
                        <p class="text-sm text-gray-500">Regular Price</p>
                        <p class="text-2xl font-bold text-gray-800">${{ number_format($package->price, 2) }}</p>
                    </div>
                    @if($package->sale_price)
                        <div>
                            <p class="text-sm text-gray-500">Sale Price</p>
                            <p class="text-xl font-bold text-green-600">${{ number_format($package->sale_price, 2) }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($package->image)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Featured Image</h2>
                    <img src="{{ $package->image_url }}" alt="" class="w-full rounded-lg object-cover">
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <form action="{{ route('admin.packages.toggle-featured', $package) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                            <i class="fas fa-star {{ $package->featured ? 'text-yellow-500' : 'text-gray-400' }} mr-2"></i>
                            {{ $package->featured ? 'Remove from Featured' : 'Mark as Featured' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">SEO</h2>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-500">Meta Title</p>
                        <p>{{ $package->meta_title ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Meta Description</p>
                        <p>{{ Str::limit($package->meta_description, 100) ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
