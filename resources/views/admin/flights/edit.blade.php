@extends('admin.layouts.app')

@section('title', 'Edit Flight')

@section('content')
<div class="container mx-auto px-4 py-8">
    <nav class="text-sm mb-2">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('admin.flights.index') }}" class="text-blue-600 hover:underline">Flights</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">Edit {{ $flight->flight_number }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Flight: {{ $flight->flight_number }}</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.flights.update', $flight) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Airline *</label>
                <input type="text" name="airline" value="{{ old('airline', $flight->airline) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flight Number *</label>
                <input type="text" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Class Type *</label>
                <select name="class_type" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="economy" {{ old('class_type', $flight->class_type) == 'economy' ? 'selected' : '' }}>Economy</option>
                    <option value="business" {{ old('class_type', $flight->class_type) == 'business' ? 'selected' : '' }}>Business</option>
                    <option value="first" {{ old('class_type', $flight->class_type) == 'first' ? 'selected' : '' }}>First Class</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Departure City *</label>
                <input type="text" name="departure_city" value="{{ old('departure_city', $flight->departure_city) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Arrival City *</label>
                <input type="text" name="arrival_city" value="{{ old('arrival_city', $flight->arrival_city) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Departure Airport *</label>
                <input type="text" name="departure_airport" value="{{ old('departure_airport', $flight->departure_airport) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Arrival Airport *</label>
                <input type="text" name="arrival_airport" value="{{ old('arrival_airport', $flight->arrival_airport) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Departure Time *</label>
                <input type="datetime-local" name="departure_time" value="{{ old('departure_time', $flight->departure_time->format('Y-m-d\TH:i')) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Arrival Time *</label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time', $flight->arrival_time->format('Y-m-d\TH:i')) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $flight->duration_minutes) }}" min="1" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Baggage</label>
                <input type="text" name="baggage" value="{{ old('baggage', $flight->baggage) }}" placeholder="e.g., 20kg" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price *</label>
                <input type="number" name="price" value="{{ old('price', $flight->price) }}" step="0.01" min="0" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sale Price</label>
                <input type="number" name="sale_price" value="{{ old('sale_price', $flight->sale_price) }}" step="0.01" min="0" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seats Available *</label>
                <input type="number" name="seats_available" value="{{ old('seats_available', $flight->seats_available) }}" min="0" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Featured</label>
                <select name="featured" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="0" {{ old('featured', $flight->featured) == 0 ? 'selected' : '' }}>No</option>
                    <option value="1" {{ old('featured', $flight->featured) == 1 ? 'selected' : '' }}>Yes</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                <select name="status" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" {{ old('status', $flight->status) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $flight->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.flights.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Flight</button>
        </div>
    </form>
</div>
@endsection