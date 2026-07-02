@extends('admin.layouts.app')

@section('title', 'Flight Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <nav class="text-sm mb-2">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('admin.flights.index') }}" class="text-blue-600 hover:underline">Flights</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">{{ $flight->flight_number }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Flight Details</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">{{ $flight->airline }} - {{ $flight->flight_number }}</h2>

                <div class="space-y-3">
                    <p class="text-sm"><span class="font-medium text-gray-700">Airline:</span> {{ $flight->airline }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Flight Number:</span> {{ $flight->flight_number }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Class:</span> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ ucfirst($flight->class_type) }}</span></p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Status:</span> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $flight->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $flight->status ? 'Active' : 'Inactive' }}</span></p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Featured:</span> {{ $flight->featured ? 'Yes' : 'No' }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Seats Available:</span> {{ $flight->seats_available }}</p>
                    <p class="text-sm"><span class="font-medium text-gray-700">Baggage:</span> {{ $flight->baggage ?? 'N/A' }}</p>
                </div>
            </div>

            <div>
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="font-medium text-gray-700 mb-3">Route Information</h3>
                    <div class="space-y-2">
                        <p class="text-sm"><span class="font-medium text-gray-700">From:</span> {{ $flight->departure_city }} ({{ $flight->departure_airport }})</p>
                        <p class="text-sm"><span class="font-medium text-gray-700">To:</span> {{ $flight->arrival_city }} ({{ $flight->arrival_airport }})</p>
                        <p class="text-sm"><span class="font-medium text-gray-700">Departure:</span> {{ $flight->departure_time->format('M d, Y H:i') }}</p>
                        <p class="text-sm"><span class="font-medium text-gray-700">Arrival:</span> {{ $flight->arrival_time->format('M d, Y H:i') }}</p>
                        <p class="text-sm"><span class="font-medium text-gray-700">Duration:</span> {{ floor($flight->duration_minutes / 60) }}h {{ $flight->duration_minutes % 60 }}m</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-medium text-gray-700 mb-3">Pricing</h3>
                    <div class="space-y-2">
                        <p class="text-sm"><span class="font-medium text-gray-700">Price:</span> <span class="text-lg font-bold text-gray-900">${{ number_format($flight->price, 2) }}</span></p>
                        @if($flight->sale_price)
                            <p class="text-sm"><span class="font-medium text-gray-700">Sale Price:</span> <span class="text-lg font-bold text-green-600">${{ number_format($flight->sale_price, 2) }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-700">Savings:</span> <span class="text-red-600">${{ number_format($flight->price - $flight->sale_price, 2) }} ({{ round((($flight->price - $flight->sale_price) / $flight->price) * 100) }}% off)</span></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex space-x-3">
            <a href="{{ route('admin.flights.edit', $flight) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
            <form action="{{ route('admin.flights.destroy', $flight) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this flight?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection