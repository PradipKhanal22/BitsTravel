@extends('admin.layouts.app')

@section('title', 'SEO Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">SEO Settings</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.settings.general') }}" class="hover:text-primary-600">Settings</a>
                <span>/</span>
                <span class="text-gray-900">SEO</span>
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

    <form action="{{ route('admin.settings.seo.update') }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="space-y-6">
                <div>
                    <label for="seo_meta_title" class="block text-sm font-medium text-gray-700 mb-1">Default Meta Title</label>
                    <input type="text" name="seo_meta_title" id="seo_meta_title" value="{{ $seo['seo_meta_title'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Recommended: 50-60 characters</p>
                </div>

                <div>
                    <label for="seo_meta_description" class="block text-sm font-medium text-gray-700 mb-1">Default Meta Description</label>
                    <textarea name="seo_meta_description" id="seo_meta_description" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $seo['seo_meta_description'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Recommended: 150-160 characters</p>
                </div>

                <div>
                    <label for="seo_meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                    <input type="text" name="seo_meta_keywords" id="seo_meta_keywords" value="{{ $seo['seo_meta_keywords'] ?? '' }}"
                        placeholder="keyword1, keyword2, keyword3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Comma-separated keywords</p>
                </div>

                <div>
                    <label for="seo_google_analytics" class="block text-sm font-medium text-gray-700 mb-1">Google Analytics Code</label>
                    <textarea name="seo_google_analytics" id="seo_google_analytics" rows="4"
                        placeholder="<!-- Global site tag (gtag.js) - Google Analytics -->"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ $seo['seo_google_analytics'] ?? '' }}</textarea>
                </div>

                <div>
                    <label for="seo_schema_json" class="block text-sm font-medium text-gray-700 mb-1">Schema.org JSON-LD</label>
                    <textarea name="seo_schema_json" id="seo_schema_json" rows="8"
                        placeholder='{"@context": "https://schema.org", "@type": "TravelAgency", ...}'
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ $seo['seo_schema_json'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Valid JSON-LD structured data</p>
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