@extends('admin.layouts.app')

@section('title', 'Analytics Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Analytics Settings</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.settings.general') }}" class="hover:text-primary-600">Settings</a>
                <span>/</span>
                <span class="text-gray-900">Analytics</span>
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

    <form action="{{ route('admin.settings.analytics.update') }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="google_analytics_id" class="block text-sm font-medium text-gray-700 mb-1">Google Analytics ID</label>
                    <input type="text" name="google_analytics_id" id="google_analytics_id" value="{{ $analytics['google_analytics_id'] ?? '' }}"
                        placeholder="G-XXXXXXXXXX or UA-XXXXXXXX-X"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Found in your Google Analytics dashboard</p>
                </div>

                <div>
                    <label for="facebook_pixel_id" class="block text-sm font-medium text-gray-700 mb-1">Facebook Pixel ID</label>
                    <input type="text" name="facebook_pixel_id" id="facebook_pixel_id" value="{{ $analytics['facebook_pixel_id'] ?? '' }}"
                        placeholder="123456789012345"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Found in Facebook Events Manager</p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection