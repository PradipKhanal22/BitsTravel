@extends('admin.layouts.app')

@section('title', 'View Message')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.messages.index') }}" class="hover:text-primary-600">Messages</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">View</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-800">View Message</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Message Details -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">{{ $message->subject }}</h2>
            @if($message->status == 'replied')
                <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Replied</span>
            @elseif($message->is_read)
                <span class="inline-block px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Read</span>
            @else
                <span class="inline-block px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Unread</span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm border-b pb-4 mb-4">
            <div>
                <span class="text-gray-500">From:</span>
                <span class="ml-2 font-medium">{{ $message->name }}</span>
            </div>
            <div>
                <span class="text-gray-500">Email:</span>
                <span class="ml-2 font-medium">{{ $message->email }}</span>
            </div>
            <div>
                <span class="text-gray-500">Phone:</span>
                <span class="ml-2 font-medium">{{ $message->phone ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="text-sm text-gray-500 mb-2">Received: {{ $message->created_at->format('M d, Y h:i A') }}</div>

        <div class="prose max-w-none text-gray-800">
            {!! nl2br(e($message->message)) !!}
        </div>
    </div>

    <!-- Reply Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reply</h3>
        <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="space-y-4">
            @csrf

            <div>
                <label for="reply_message" class="block text-sm font-medium text-gray-700 mb-1">Your Reply <span class="text-red-600">*</span></label>
                <textarea name="reply_message" id="reply_message" rows="6" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('reply_message') }}</textarea>
            </div>

            <div class="flex items-center space-x-3">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">Send Reply</button>
                <a href="{{ route('admin.messages.index') }}" class="text-gray-600 hover:text-gray-800">Back to Messages</a>
            </div>
        </form>
    </div>
</div>
@endsection
