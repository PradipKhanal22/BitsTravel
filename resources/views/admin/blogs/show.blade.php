@extends('admin.layouts.app')

@section('title', 'Blog Details')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $blog->title }}</h1>
            <nav class="mt-2 text-sm text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.blogs.index') }}" class="hover:text-primary-600">Blogs</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">{{ Str::limit($blog->title, 30) }}</span>
            </nav>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.blogs.edit', $blog) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md text-sm hover:bg-yellow-600">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-400">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                @if($blog->featured_image)
                    <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" class="w-full h-64 object-cover rounded-lg mb-4">
                @endif
                <div class="prose max-w-none">
                    {!! $blog->content !!}
                </div>
            </div>

            @if($blog->excerpt)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-2">Excerpt</h2>
                    <p class="text-gray-600">{{ $blog->excerpt }}</p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Details</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Status</span>
                        <span class="px-2 py-1 text-xs rounded-full {{ $blog->status ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $blog->status ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Category</span>
                        <span class="text-sm font-medium">{{ $blog->category->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Author</span>
                        <span class="text-sm font-medium">{{ $blog->author->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Featured</span>
                        <span class="text-sm font-medium">{{ $blog->featured ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Published</span>
                        <span class="text-sm font-medium">{{ $blog->published_at ? $blog->published_at->format('M d, Y h:i A') : 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Created</span>
                        <span class="text-sm font-medium">{{ $blog->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            @if($blog->tags)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Tags</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach(is_array($blog->tags) ? $blog->tags : explode(',', $blog->tags) as $tag)
                            <span class="px-3 py-1 bg-primary-100 text-primary-800 text-xs rounded-full">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">SEO</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Meta Title</p>
                        <p class="text-sm font-medium">{{ $blog->meta_title ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Meta Description</p>
                        <p class="text-sm">{{ $blog->meta_description ?: 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700">
                        <i class="fas fa-trash mr-1"></i> Delete Blog
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
