@extends('admin.layouts.app')

@section('title', 'General Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">General Settings</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.settings.general') }}" class="hover:text-primary-600">Settings</a>
                <span>/</span>
                <span class="text-gray-900">General</span>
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

    <form action="{{ route('admin.settings.general.update') }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="site_name" class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                    <input type="text" name="site_name" id="site_name" value="{{ $settings['site_name'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="site_tagline" class="block text-sm font-medium text-gray-700 mb-1">Site Tagline</label>
                    <input type="text" name="site_tagline" id="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="site_email" class="block text-sm font-medium text-gray-700 mb-1">Site Email</label>
                    <input type="email" name="site_email" id="site_email" value="{{ $settings['site_email'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="site_phone" class="block text-sm font-medium text-gray-700 mb-1">Site Phone</label>
                    <input type="text" name="site_phone" id="site_phone" value="{{ $settings['site_phone'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div class="md:col-span-2">
                    <label for="site_address" class="block text-sm font-medium text-gray-700 mb-1">Site Address</label>
                    <textarea name="site_address" id="site_address" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $settings['site_address'] ?? '' }}</textarea>
                </div>

                <div>
                    <label for="maintenance_mode" class="block text-sm font-medium text-gray-700 mb-1">Maintenance Mode</label>
                    <select name="maintenance_mode" id="maintenance_mode"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        <option value="0" {{ ($settings['maintenance_mode'] ?? 0) == 0 ? 'selected' : '' }}>Disabled</option>
                        <option value="1" {{ ($settings['maintenance_mode'] ?? 0) == 1 ? 'selected' : '' }}>Enabled</option>
                    </select>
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