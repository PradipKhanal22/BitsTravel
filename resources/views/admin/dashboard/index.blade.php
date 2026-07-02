@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Bookings</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_bookings'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-dollar-sign text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800">${{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-hiking text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Tours</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_tours'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-pink-100 rounded-full">
                    <i class="fas fa-suitcase text-pink-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Packages</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_packages'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-full">
                    <i class="fas fa-blog text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Blogs</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_blogs'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-envelope text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Messages</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_messages'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-teal-100 rounded-full">
                    <i class="fas fa-newspaper text-teal-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Subscribers</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_subscribers'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings & Latest Users -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h2 class="text-lg font-semibold">Recent Bookings</h2>
            </div>
            <div class="p-4">
                @forelse($recentBookings as $booking)
                    <div class="flex items-center justify-between py-3 border-b last:border-0">
                        <div>
                            <p class="font-medium">{{ $booking->customer->full_name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500">{{ $booking->booking_number }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium">${{ number_format($booking->total_amount, 2) }}</p>
                            <span class="inline-block px-2 py-1 text-xs rounded-full bg-{{ $booking->status_color }}-100 text-{{ $booking->status_color }}-800">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No bookings yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h2 class="text-lg font-semibold">Latest Users</h2>
            </div>
            <div class="p-4">
                @forelse($latestUsers as $user)
                    <div class="flex items-center justify-between py-3 border-b last:border-0">
                        <div class="flex items-center">
                            <img src="{{ $user->avatar_url }}" alt="" class="w-10 h-10 rounded-full">
                            <div class="ml-3">
                                <p class="font-medium">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="inline-block px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                            {{ $user->role->name ?? 'No Role' }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No users yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
