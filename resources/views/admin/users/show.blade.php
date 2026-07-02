@extends('admin.layouts.app')

@section('title', $user->name)

@section('content')
<div class="space-y-6">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.users.index') }}" class="hover:text-primary-600">Users</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">{{ $user->name }}</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-800">User Details</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- User Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start space-x-6">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full">
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500">{{ $user->email }}</p>
                <div class="flex items-center space-x-4 mt-3">
                    <span class="inline-block px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $user->role->name ?? 'No Role' }}</span>
                    @if($user->status == 'active')
                        <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                    @else
                        <span class="inline-block px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ ucfirst($user->status) }}</span>
                    @endif
                </div>
            </div>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 pt-6 border-t">
            <div>
                <span class="text-sm text-gray-500">Phone</span>
                <p class="font-medium">{{ $user->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Member Since</span>
                <p class="font-medium">{{ $user->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Last Updated</span>
                <p class="font-medium">{{ $user->updated_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Activity Logs -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Activity Logs</h3>
        </div>
        <div class="p-6">
            @if(isset($user->activityLogs) && $user->activityLogs->count())
                <div class="space-y-4">
                    @foreach($user->activityLogs as $log)
                        <div class="flex items-start space-x-3 pb-4 border-b last:border-0">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-circle text-xs text-gray-400"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-800">{{ $log->description }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $log->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No activity logs found.</p>
            @endif
        </div>
    </div>

    <div>
        <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-800"><i class="fas fa-arrow-left mr-1"></i> Back to Users</a>
    </div>
</div>
@endsection
