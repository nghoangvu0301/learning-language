@extends('layouts.admin')

@section('title', 'Quản lý Phân quyền — Admin')
@section('page-title', 'Quản lý Phân quyền')

@section('content')

<div class="admin-card p-4 mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-lg font-bold text-slate-200">Danh sách Vai trò (Roles)</h3>
        <p class="text-xs text-slate-400">Quản lý các nhóm quyền và thiết lập tính năng truy cập.</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="admin-btn-primary bg-emerald-600 hover:bg-emerald-500">
        + Tạo Vai trò mới
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Vai trò</th>
                    <th>Số lượng quyền</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td class="text-slate-400 text-sm">#{{ $role->id }}</td>
                        <td>
                            <span class="admin-badge 
                                @if($role->name === 'admin') bg-blue-500/10 text-blue-400 border-blue-500/30
                                @elseif($role->name === 'teacher') bg-amber-500/10 text-amber-400 border-amber-500/30
                                @elseif($role->name === 'student') bg-emerald-500/10 text-emerald-400 border-emerald-500/30
                                @else bg-slate-500/10 text-slate-300 border-slate-500/30
                                @endif">
                                {{ strtoupper($role->name) }}
                            </span>
                        </td>
                        <td>
                            <span class="text-sm text-slate-300 bg-slate-800 px-3 py-1 rounded-full border border-slate-700">
                                {{ $role->permissions_count }} quyền
                            </span>
                        </td>
                        <td class="text-slate-400 text-sm">{{ $role->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.roles.edit', $role) }}" 
                                   class="text-xs text-blue-400 hover:text-blue-300 transition-colors px-2 py-1 rounded bg-blue-500/5 hover:bg-blue-500/10">
                                    @if($role->name === 'admin') 👁️ Xem @else ✏️ Sửa @endif
                                </a>
                                @if($role->name !== 'admin' && $role->name !== 'student' && $role->name !== 'teacher')
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" 
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa vai trò {{ $role->name }}? Tất cả người dùng thuộc vai trò này có thể bị mất quyền.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-xs text-red-400 hover:text-red-300 transition-colors px-2 py-1 rounded bg-red-500/5 hover:bg-red-500/10">
                                            🗑️ Xóa
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-500 py-8">Chưa có vai trò nào được tạo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
