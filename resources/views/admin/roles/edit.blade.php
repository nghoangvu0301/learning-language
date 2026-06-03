@extends('layouts.admin')

@section('title', 'Chỉnh sửa Vai trò — Admin')
@section('page-title', 'Chỉnh sửa Vai trò: ' . strtoupper($role->name))

@section('content')

<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')

        {{-- Role Info --}}
        <div class="admin-card p-6 mb-6">
            <h3 class="text-lg font-bold text-slate-200 mb-4 border-b border-slate-800 pb-2">Thông tin chung</h3>
            
            <div class="mb-2">
                <label class="block text-sm font-medium text-slate-300 mb-2">Tên Vai trò</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" required
                       class="admin-input w-full md:w-1/2 @error('name') border-red-500 @enderror">
                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <p class="text-xs text-slate-500">Đổi tên sẽ tự động cập nhật cho cả hệ thống Web và API.</p>
        </div>

        {{-- Permissions Selection --}}
        <div class="admin-card p-6 mb-6">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-lg font-bold text-slate-200">Quyền Hạn (Permissions)</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = true)" class="text-xs text-blue-400 hover:text-blue-300 bg-blue-500/10 px-3 py-1.5 rounded-lg border border-blue-500/20">
                        ☑️ Chọn tất cả
                    </button>
                    <button type="button" onclick="document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false)" class="text-xs text-slate-400 hover:text-slate-300 bg-slate-500/10 px-3 py-1.5 rounded-lg border border-slate-500/20">
                        ☐ Bỏ chọn tất cả
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($permissions as $permission)
                    <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-700/50 hover:bg-slate-800/50 cursor-pointer transition-colors group
                        {{ isset($rolePermissions[$permission->id]) ? 'bg-blue-500/5 border-blue-500/20' : '' }}">
                        <div class="pt-0.5">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                   class="perm-checkbox w-4 h-4 text-blue-500 bg-slate-900 border-slate-700 rounded focus:ring-blue-600 focus:ring-2"
                                   {{ isset($rolePermissions[$permission->id]) ? 'checked' : '' }}>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-200 group-hover:text-blue-400 transition-colors capitalize">{{ str_replace('_', ' ', $permission->name) }}</p>
                            <p class="text-[10px] text-slate-500 mt-0.5 font-mono">{{ $permission->name }}</p>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('permissions') <p class="text-red-400 text-sm mt-3">{{ $message }}</p> @enderror
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="admin-btn-primary">💾 Cập nhật Vai trò</button>
            <a href="{{ route('admin.roles.index') }}" class="admin-btn-secondary text-sm">← Quay lại</a>
        </div>
    </form>
</div>

@endsection
