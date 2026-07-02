@extends('admin.layouts.app')

@section('title', 'Social Media Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Social Media Settings</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.settings.general') }}" class="hover:text-primary-600">Settings</a>
                <span>/</span>
                <span class="text-gray-900">Social Media</span>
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

    <form action="{{ route('admin.settings.social.update') }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="space-y-4">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                        <i class="fab fa-facebook-f text-white"></i>
                    </div>
                    <div class="flex-1">
                        <label for="social_facebook" class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                        <input type="url" name="social_facebook" id="social_facebook" value="{{ $social['social_facebook'] ?? '' }}"
                            placeholder="https://facebook.com/yourpage"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center">
                        <i class="fab fa-twitter text-white"></i>
                    </div>
                    <div class="flex-1">
                        <label for="social_twitter" class="block text-sm font-medium text-gray-700 mb-1">Twitter URL</label>
                        <input type="url" name="social_twitter" id="social_twitter" value="{{ $social['social_twitter'] ?? '' }}"
                            placeholder="https://twitter.com/yourhandle"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-600 via-pink-500 to-orange-400 flex items-center justify-center">
                        <i class="fab fa-instagram text-white"></i>
                    </div>
                    <div class="flex-1">
                        <label for="social_instagram" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                        <input type="url" name="social_instagram" id="social_instagram" value="{{ $social['social_instagram'] ?? '' }}"
                            placeholder="https://instagram.com/yourprofile"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-red-600 flex items-center justify-center">
                        <i class="fab fa-youtube text-white"></i>
                    </div>
                    <div class="flex-1">
                        <label for="social_youtube" class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                        <input type="url" name="social_youtube" id="social_youtube" value="{{ $social['social_youtube'] ?? '' }}"
                            placeholder="https://youtube.com/yourchannel"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-blue-700 flex items-center justify-center">
                        <i class="fab fa-linkedin-in text-white"></i>
                    </div>
                    <div class="flex-1">
                        <label for="social_linkedin" class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                        <input type="url" name="social_linkedin" id="social_linkedin" value="{{ $social['social_linkedin'] ?? '' }}"
                            placeholder="https://linkedin.com/company/yourcompany"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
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