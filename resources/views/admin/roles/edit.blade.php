@extends('admin.layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <nav class="flex text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('admin.roles.index') }}" class="hover:text-primary-600">Roles</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800">Edit</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-800">Edit Role</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Role Name <span class="text-red-600">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="3"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description', $role->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Permissions <span class="text-red-600">*</span></label>
            <div class="space-y-4">
                @foreach($groupedPermissions as $module => $permissions)
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            @php
                                $modulePermIds = $permissions->pluck('id')->toArray();
                                $allChecked = count(array_intersect($modulePermIds, old('permissions', $role->permissions->pluck('id')->toArray()))) === count($modulePermIds);
                            @endphp
                            <input type="checkbox" id="module_{{ Str::slug($module) }}" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 module-checkbox" data-module="{{ Str::slug($module) }}" {{ $allChecked ? 'checked' : '' }}>
                            <label for="module_{{ Str::slug($module) }}" class="ml-2 text-sm font-semibold text-gray-700 uppercase">{{ $module }}</label>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 ml-6">
                            @foreach($permissions as $permission)
                                <div class="flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        id="perm_{{ $permission->id }}"
                                        class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 permission-checkbox module-{{ Str::slug($module) }}"
                                        {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                    <label for="perm_{{ $permission->id }}" class="ml-2 text-sm text-gray-600">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">Update Role</button>
            <a href="{{ route('admin.roles.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.module-checkbox').forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener('change', function() {
            const module = this.dataset.module;
            document.querySelectorAll('.module-' + module).forEach(cb => {
                cb.checked = this.checked;
            });
        });
    });
</script>
@endpush
@endsection
