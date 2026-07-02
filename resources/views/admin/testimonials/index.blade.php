@extends('admin.layouts.app')

@section('title', 'Testimonials')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Testimonials</h1>
            <nav class="mt-2 text-sm text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">Testimonials</span>
            </nav>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm hover:bg-primary-700">
            <i class="fas fa-plus mr-1"></i> Add Testimonial
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.testimonials.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or review" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Featured</label>
                <select name="featured" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <option value="">All</option>
                    <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured</option>
                    <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Not Featured</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm hover:bg-primary-700">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-400">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Testimonials Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($testimonials as $testimonial)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <img src="{{ $testimonial->image_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->name) }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover">
                        <div class="ml-3">
                            <h3 class="font-semibold text-gray-800">{{ $testimonial->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $testimonial->designation }}</p>
                        </div>
                        @if($testimonial->featured)
                            <span class="ml-auto px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star mr-1"></i> Featured
                            </span>
                        @endif
                    </div>
                    <div class="mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-{{ $i <= $testimonial->rating ? 'yellow-400' : 'gray-300' }}"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-3">{{ $testimonial->review }}</p>
                </div>
                <div class="px-6 py-3 bg-gray-50 border-t flex items-center justify-between">
                    <span class="px-2 py-1 text-xs rounded-full {{ $testimonial->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $testimonial->status ? 'Active' : 'Inactive' }}
                    </span>
                    <div class="space-x-3">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-primary-600 hover:text-primary-900 text-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow p-12 text-center text-gray-500">
                No testimonials found.
            </div>
        @endforelse
    </div>

    <div class="bg-white rounded-lg shadow px-6 py-4">
        {{ $testimonials->withQueryString()->links() }}
    </div>
</div>
@endsection
