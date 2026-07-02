@extends('admin.layouts.app')

@section('title', 'FAQs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-sm text-gray-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">FAQs</span>
            </nav>
            <h1 class="text-2xl font-bold text-gray-800">FAQs</h1>
        </div>
        <a href="{{ route('admin.faq.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
            <i class="fas fa-plus mr-2"></i> Add FAQ
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Category Filter -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('admin.faq.index') }}" class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700">Filter by Category:</label>
            <select name="category" class="border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Filter</button>
            @if(request('category'))
                <a href="{{ route('admin.faq.index') }}" class="text-red-600 hover:text-red-800 text-sm">Clear</a>
            @endif
        </form>
    </div>

    <!-- FAQs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sort Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($faqs as $faq)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ Str::limit($faq->question, 80) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $faq->category }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $faq->sort_order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($faq->status)
                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="inline-block px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('admin.faq.edit', $faq) }}" class="text-primary-600 hover:text-primary-900 mr-3"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No FAQs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="">{{ $faqs->withQueryString()->links() }}</div>
</div>
@endsection
