@extends('admin.layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Menu</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.menus.index') }}" class="hover:text-primary-600">Menus</a>
                <span>/</span>
                <span class="text-gray-900">{{ $menu->name }}</span>
            </nav>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Menu Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <select name="location" id="location" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        <option value="main" {{ old('location', $menu->location) == 'main' ? 'selected' : '' }}>Main Navigation</option>
                        <option value="footer" {{ old('location', $menu->location) == 'footer' ? 'selected' : '' }}>Footer</option>
                        <option value="quick_links" {{ old('location', $menu->location) == 'quick_links' ? 'selected' : '' }}>Quick Links</option>
                        <option value="social" {{ old('location', $menu->location) == 'social' ? 'selected' : '' }}>Social Links</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        <option value="1" {{ old('status', $menu->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $menu->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg flex items-center justify-end space-x-3">
            <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                Update Menu
            </button>
        </div>
    </form>
</div>
@endsection