@extends('admin.layouts.app')

@section('title', 'Edit Country')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Country</h1>
            <nav class="flex mt-1" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li><a href="{{ route('admin.countries.index') }}" class="hover:text-primary-600">Countries</a></li>
                    <li><span class="mx-1">/</span></li>
                    <li class="text-gray-800 font-medium">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.countries.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-1"></i> Back to List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.countries.update', $country) }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Country Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $country->name) }}" required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-500 @enderror"
                    placeholder="e.g. Nepal">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="iso_code" class="block text-sm font-medium text-gray-700 mb-1">ISO Code <span class="text-red-500">*</span></label>
                <input type="text" name="iso_code" id="iso_code" value="{{ old('iso_code', $country->iso_code) }}" required maxlength="2"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('iso_code') border-red-500 @enderror"
                    placeholder="e.g. NP">
                @error('iso_code')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone_code" class="block text-sm font-medium text-gray-700 mb-1">Phone Code <span class="text-red-500">*</span></label>
                <input type="text" name="phone_code" id="phone_code" value="{{ old('phone_code', $country->phone_code) }}" required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('phone_code') border-red-500 @enderror"
                    placeholder="e.g. 977">
                @error('phone_code')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="currency" class="block text-sm font-medium text-gray-700 mb-1">Currency <span class="text-red-500">*</span></label>
                <input type="text" name="currency" id="currency" value="{{ old('currency', $country->currency) }}" required
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('currency') border-red-500 @enderror"
                    placeholder="e.g. NPR">
                @error('currency')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="flag" class="block text-sm font-medium text-gray-700 mb-1">Flag Image</label>
                @if($country->flag)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $country->flag) }}" alt="{{ $country->name }}" class="w-16 h-12 rounded object-cover">
                    </div>
                @endif
                <input type="file" name="flag" id="flag" accept="image/*"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('flag') border-red-500 @enderror">
                @error('flag')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <label class="flex items-center space-x-3 mt-2">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status', $country->status) ? 'checked' : '' }}
                        class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-600">Active</span>
                </label>
            </div>
        </div>

        <div class="mt-6 flex items-center space-x-3">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-save mr-1"></i> Update Country
            </button>
            <a href="{{ route('admin.countries.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
