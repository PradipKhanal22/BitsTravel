@extends('admin.layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Company Settings</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.settings.general') }}" class="hover:text-primary-600">Settings</a>
                <span>/</span>
                <span class="text-gray-900">Company</span>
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

    <form action="{{ route('admin.settings.company.update') }}" method="POST" enctype="multipart/form-data"
        class="bg-white rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                    <input type="text" name="company_name" id="company_name" value="{{ $company['company_name'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="company_tagline" class="block text-sm font-medium text-gray-700 mb-1">Company Tagline</label>
                    <input type="text" name="company_tagline" id="company_tagline" value="{{ $company['company_tagline'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="company_email" class="block text-sm font-medium text-gray-700 mb-1">Company Email</label>
                    <input type="email" name="company_email" id="company_email" value="{{ $company['company_email'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label for="company_phone" class="block text-sm font-medium text-gray-700 mb-1">Company Phone</label>
                    <input type="text" name="company_phone" id="company_phone" value="{{ $company['company_phone'] ?? '' }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div class="md:col-span-2">
                    <label for="company_address" class="block text-sm font-medium text-gray-700 mb-1">Company Address</label>
                    <textarea name="company_address" id="company_address" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $company['company_address'] ?? '' }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="google_maps" class="block text-sm font-medium text-gray-700 mb-1">Google Maps Embed Code</label>
                    <textarea name="google_maps" id="google_maps" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ $company['google_maps'] ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Logo</label>
                    <div class="mt-1 flex items-center space-x-4">
                        @if(!empty($company['company_logo']))
                            <img src="{{ asset('storage/' . $company['company_logo']) }}" alt="Logo" class="h-16 w-auto rounded border">
                        @endif
                        <div class="flex-1">
                            <input type="file" name="company_logo" id="company_logo" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                                onchange="previewImage(this, 'logo-preview')">
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, SVG up to 2MB</p>
                        </div>
                    </div>
                    <img id="logo-preview" class="mt-2 h-16 w-auto rounded border hidden" alt="Preview">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Favicon</label>
                    <div class="mt-1 flex items-center space-x-4">
                        @if(!empty($company['company_favicon']))
                            <img src="{{ asset('storage/' . $company['company_favicon']) }}" alt="Favicon" class="h-8 w-8 rounded border">
                        @endif
                        <div class="flex-1">
                            <input type="file" name="company_favicon" id="company_favicon" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                            <p class="text-xs text-gray-500 mt-1">ICO, PNG up to 500KB</p>
                        </div>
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

@push('scripts')
<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection