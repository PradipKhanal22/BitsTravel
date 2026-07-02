@extends('admin.layouts.app')

@section('title', 'Homepage CMS')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Homepage CMS</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <span class="text-gray-900">Homepage</span>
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

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.homepage.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Hero Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-image mr-2 text-primary-600"></i>Hero Section</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="hero_title" class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" id="hero_title"
                        value="{{ $sections->where('key', 'hero_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" id="hero_subtitle"
                        value="{{ $sections->where('key', 'hero_subtitle')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="hero_button_text" class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                        <input type="text" name="hero_button_text" id="hero_button_text"
                            value="{{ $sections->where('key', 'hero_button_text')->first()->value ?? '' }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label for="hero_button_url" class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                        <input type="url" name="hero_button_url" id="hero_button_url"
                            value="{{ $sections->where('key', 'hero_button_url')->first()->value ?? '' }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-chart-bar mr-2 text-primary-600"></i>Statistics Section</h2>
            </div>
            <div class="p-6">
                <div>
                    <label for="statistics_title" class="block text-sm font-medium text-gray-700 mb-1">Statistics Title</label>
                    <input type="text" name="statistics_title" id="statistics_title"
                        value="{{ $sections->where('key', 'statistics_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-star mr-2 text-primary-600"></i>Features Section</h2>
            </div>
            <div class="p-6">
                <div>
                    <label for="features_title" class="block text-sm font-medium text-gray-700 mb-1">Features Title</label>
                    <input type="text" name="features_title" id="features_title"
                        value="{{ $sections->where('key', 'features_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
            </div>
        </div>

        <!-- Why Choose Us Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-question-circle mr-2 text-primary-600"></i>Why Choose Us Section</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="why_choose_title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="why_choose_title" id="why_choose_title"
                        value="{{ $sections->where('key', 'why_choose_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label for="why_choose_content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="why_choose_content" id="why_choose_content" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $sections->where('key', 'why_choose_content')->first()->value ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-bullhorn mr-2 text-primary-600"></i>Call to Action Section</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="cta_title" class="block text-sm font-medium text-gray-700 mb-1">CTA Title</label>
                    <input type="text" name="cta_title" id="cta_title"
                        value="{{ $sections->where('key', 'cta_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label for="cta_content" class="block text-sm font-medium text-gray-700 mb-1">CTA Content</label>
                    <textarea name="cta_content" id="cta_content" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $sections->where('key', 'cta_content')->first()->value ?? '' }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="cta_button_text" class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                        <input type="text" name="cta_button_text" id="cta_button_text"
                            value="{{ $sections->where('key', 'cta_button_text')->first()->value ?? '' }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label for="cta_button_url" class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                        <input type="url" name="cta_button_url" id="cta_button_url"
                            value="{{ $sections->where('key', 'cta_button_url')->first()->value ?? '' }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Newsletter Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-900"><i class="fas fa-envelope mr-2 text-primary-600"></i>Newsletter Section</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label for="newsletter_title" class="block text-sm font-medium text-gray-700 mb-1">Newsletter Title</label>
                    <input type="text" name="newsletter_title" id="newsletter_title"
                        value="{{ $sections->where('key', 'newsletter_title')->first()->value ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label for="newsletter_content" class="block text-sm font-medium text-gray-700 mb-1">Newsletter Content</label>
                    <textarea name="newsletter_content" id="newsletter_content" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $sections->where('key', 'newsletter_content')->first()->value ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                Save All Changes
            </button>
        </div>
    </form>
</div>
@endsection