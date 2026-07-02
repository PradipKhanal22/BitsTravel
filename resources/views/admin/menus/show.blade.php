@extends('admin.layouts.app')

@section('title', $menu->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $menu->name }}</h1>
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.menus.index') }}" class="hover:text-primary-600">Menus</a>
                <span>/</span>
                <span class="text-gray-900">{{ $menu->name }}</span>
            </nav>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.menus.edit', $menu) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.menus.index') }}" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Menu Items</h2>
            </div>
            <div class="p-4">
                @if($menu->items->isEmpty())
                    <p class="text-gray-500 text-center py-8">No items in this menu yet.</p>
                @else
                    <div class="space-y-2">
                        @foreach($menu->items->whereNull('parent_id') as $item)
                            <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        @if($item->icon)
                                            <i class="{{ $item->icon }} text-gray-400"></i>
                                        @endif
                                        <div>
                                            <span class="font-medium text-gray-900">{{ $item->title }}</span>
                                            <span class="text-sm text-gray-500 ml-2">{{ $item->url }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-400">Order: {{ $item->sort_order }}</span>
                                        @if($item->target === '_blank')
                                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">New Tab</span>
                                        @endif
                                        <button onclick="editItem({{ $item->id }}, '{{ $item->title }}', '{{ $item->url }}', '{{ $item->parent_id }}', '{{ $item->target }}', '{{ $item->icon }}', {{ $item->sort_order }})"
                                            class="text-yellow-600 hover:text-yellow-800">
                                            <i class="fas fa-edit text-sm"></i>
                                        </button>
                                        <form action="{{ route('admin.menus.items.destroy', [$menu, $item]) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @if($item->children->count())
                                    <div class="ml-8 mt-2 space-y-2 border-l-2 border-gray-100 pl-3">
                                        @foreach($item->children as $child)
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-2">
                                                    @if($child->icon)
                                                        <i class="{{ $child->icon }} text-gray-400 text-sm"></i>
                                                    @endif
                                                    <span class="text-sm text-gray-700">{{ $child->title }}</span>
                                                    <span class="text-xs text-gray-400">{{ $child->url }}</span>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <button onclick="editItem({{ $child->id }}, '{{ $child->title }}', '{{ $child->url }}', '{{ $child->parent_id }}', '{{ $child->target }}', '{{ $child->icon }}', {{ $child->sort_order }})"
                                                        class="text-yellow-600 hover:text-yellow-800">
                                                        <i class="fas fa-edit text-xs"></i>
                                                    </button>
                                                    <form action="{{ route('admin.menus.items.destroy', [$menu, $child]) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('Delete this item?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                                            <i class="fas fa-trash text-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900" id="item-form-title">Add Menu Item</h2>
            </div>
            <div class="p-4">
                <form id="menu-item-form" action="{{ route('admin.menus.items.store', $menu) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="item_id" id="item_id" value="">

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" id="title" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    </div>

                    <div>
                        <label for="url" class="block text-sm font-medium text-gray-700 mb-1">URL</label>
                        <input type="text" name="url" id="url" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    </div>

                    <div>
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">Parent Item</label>
                        <select name="parent_id" id="parent_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                            <option value="">None (Top Level)</option>
                            @foreach($menu->items->whereNull('parent_id') as $item)
                                <option value="{{ $item->id }}">{{ $item->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="target" class="block text-sm font-medium text-gray-700 mb-1">Target</label>
                            <select name="target" id="target"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                                <option value="_self">Same Window</option>
                                <option value="_blank">New Tab</option>
                            </select>
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" value="0"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Icon Class</label>
                        <input type="text" name="icon" id="icon" placeholder="fas fa-home"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                        <p class="text-xs text-gray-500 mt-1">Font Awesome class (e.g., fas fa-home)</p>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors text-sm" id="item-submit-btn">
                        Add Item
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editItem(id, title, url, parentId, target, icon, sortOrder) {
        document.getElementById('item_id').value = id;
        document.getElementById('title').value = title;
        document.getElementById('url').value = url;
        document.getElementById('parent_id').value = parentId || '';
        document.getElementById('target').value = target;
        document.getElementById('icon').value = icon;
        document.getElementById('sort_order').value = sortOrder;
        document.getElementById('item-form-title').textContent = 'Edit Menu Item';
        document.getElementById('item-submit-btn').textContent = 'Update Item';
        document.getElementById('menu-item-form').action = '{{ url("admin/menus/$menu->id/items") }}/' + id;
        document.querySelector('input[name="_method"]')?.remove();
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        document.getElementById('menu-item-form').appendChild(methodInput);
    }
</script>
@endpush
@endsection