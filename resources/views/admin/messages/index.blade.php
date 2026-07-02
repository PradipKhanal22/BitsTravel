@extends('admin.layouts.app')

@section('title', 'Contact Messages')

@section('content')
<div class="space-y-6">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">Messages</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-800">Contact Messages</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Status Filter -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700">Status:</label>
            <select name="status" class="border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="">All</option>
                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Unread</option>
                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
                <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Filter</button>
            @if(request('status'))
                <a href="{{ route('admin.messages.index') }}" class="text-red-600 hover:text-red-800 text-sm">Clear</a>
            @endif
        </form>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">From</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($messages as $message)
                    <tr class="hover:bg-gray-50 {{ !$message->is_read ? 'bg-blue-50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $message->name }}</div>
                            <div class="text-sm text-gray-500">{{ $message->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 {{ !$message->is_read ? 'font-semibold' : '' }}">{{ Str::limit($message->subject, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($message->status == 'replied')
                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Replied</span>
                            @elseif($message->is_read)
                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Read</span>
                            @else
                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Unread</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-primary-600 hover:text-primary-900 mr-3"><i class="fas fa-eye"></i></a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="">{{ $messages->withQueryString()->links() }}</div>
</div>
@endsection
