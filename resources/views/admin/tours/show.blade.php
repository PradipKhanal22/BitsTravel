@extends('admin.layouts.app')

@section('title', $tour->title)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $tour->title }}</h1>
            <nav class="flex mt-2 text-sm text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.tours.index') }}" class="hover:text-primary-600">Tours</a>
                <span class="mx-2">/</span>
                <span>{{ $tour->title }}</span>
            </nav>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.tours.edit', $tour) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <a href="{{ route('admin.tours.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Details</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="font-medium">{{ $tour->category->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Destination</p>
                        <p class="font-medium">{{ $tour->destination->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Duration</p>
                        <p class="font-medium">{{ $tour->duration_days }}D / {{ $tour->duration_nights }}N</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Group Size</p>
                        <p class="font-medium">{{ $tour->group_size ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Difficulty</p>
                        <p class="font-medium capitalize">{{ $tour->difficulty ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Language</p>
                        <p class="font-medium">{{ $tour->language ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-medium">{{ $tour->location ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span class="px-2 py-1 text-xs rounded-full {{ $tour->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($tour->status) }}
                        </span>
                    </div>
                </div>
            </div>

            @if($tour->overview)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Overview</h2>
                    <p class="text-gray-600 whitespace-pre-line">{{ $tour->overview }}</p>
                </div>
            @endif

            @if($tour->itinerary)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Itinerary</h2>
                    <div class="text-gray-600 whitespace-pre-line">{{ $tour->itinerary }}</div>
                </div>
            @endif

            @if($tour->includes || $tour->excludes)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Includes & Excludes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($tour->includes)
                            <div>
                                <h3 class="font-medium text-green-700 mb-2"><i class="fas fa-check-circle mr-2"></i>Includes</h3>
                                <ul class="space-y-1">
                                    @foreach(explode("\n", $tour->includes) as $item)
                                        @if(trim($item))
                                            <li class="text-sm text-gray-600">• {{ trim($item) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if($tour->excludes)
                            <div>
                                <h3 class="font-medium text-red-700 mb-2"><i class="fas fa-times-circle mr-2"></i>Excludes</h3>
                                <ul class="space-y-1">
                                    @foreach(explode("\n", $tour->excludes) as $item)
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

            @if($tour->gallery && count($tour->gallery) > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($tour->gallery as $image)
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
                        <p class="text-2xl font-bold text-gray-800">${{ number_format($tour->price, 2) }}</p>
                    </div>
                    @if($tour->sale_price)
                        <div>
                            <p class="text-sm text-gray-500">Sale Price</p>
                            <p class="text-xl font-bold text-green-600">${{ number_format($tour->sale_price, 2) }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <form action="{{ route('admin.tours.toggle-featured', $tour) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full text-left px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                            <i class="fas fa-star {{ $tour->featured ? 'text-yellow-500' : 'text-gray-400' }} mr-2"></i>
                            {{ $tour->featured ? 'Remove from Featured' : 'Mark as Featured' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Bookings ({{ $tour->bookings->count() }})</h2>
                <div class="space-y-2 max-h-64 overflow-y-auto">
                    @forelse($tour->bookings->take(10) as $booking)
                        <div class="flex items-center justify-between py-2 border-b last:border-0">
                            <div>
                                <p class="text-sm font-medium">{{ $booking->customer->full_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->created_at->format('M d, Y') }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4 text-sm">No bookings yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Reviews ({{ $tour->reviews->count() }})</h2>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @forelse($tour->reviews->take(5) as $review)
                        <div class="border-b pb-3 last:border-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium">{{ $review->user->name ?? 'Anonymous' }}</p>
                                <div class="text-yellow-500 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $review->created_at->format('M d, Y') }}</p>
                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($review->comment, 100) }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4 text-sm">No reviews yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">SEO</h2>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-500">Meta Title</p>
                        <p>{{ $tour->meta_title ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Meta Description</p>
                        <p>{{ Str::limit($tour->meta_description, 100) ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
