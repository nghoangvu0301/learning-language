@extends('layouts.admin')

@section('title', 'Quản lý người dùng — Admin')
@section('page-title', 'Quản lý người dùng')

@section('content')

{{-- Search & Filters --}}
<div class="admin-card p-4 mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs text-slate-400 font-medium mb-1">Tìm kiếm</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Tên hoặc email..."
                   class="admin-input w-full text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-400 font-medium mb-1">Vai trò</label>
            <select name="role" class="admin-select text-sm">
                <option value="">Tất cả</option>
                <option value="student" {{ $role === 'student' ? 'selected' : '' }}>Student</option>
                <option value="teacher" {{ $role === 'teacher' ? 'selected' : '' }}>Teacher</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 font-medium mb-1">Trạng thái</label>
            <select name="status" class="admin-select text-sm">
                <option value="">Tất cả</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="banned" {{ $status === 'banned' ? 'selected' : '' }}>Banned</option>
            </select>
        </div>
        <button type="submit" class="admin-btn-primary text-sm">🔍 Tìm</button>
        <a href="{{ route('admin.users.create') }}" class="admin-btn-primary text-sm bg-emerald-600 hover:bg-emerald-500">+ Thêm mới</a>
    </form>
</div>

{{-- Users Table --}}
<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-slate-400 text-sm">#{{ $user->id }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-xs">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-medium">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-slate-300 text-sm">{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="admin-badge 
                                    @if($role->name === 'admin') bg-blue-500/10 text-blue-400 border-blue-500/30
                                    @elseif($role->name === 'teacher') bg-amber-500/10 text-amber-400 border-amber-500/30
                                    @else bg-slate-500/10 text-slate-300 border-slate-500/30
                                    @endif">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <span class="admin-badge 
                                @if($user->status === 'active') admin-badge-active
                                @elseif($user->status === 'inactive') admin-badge-inactive
                                @else admin-badge-banned
                                @endif">
                                {{ $user->status ?? 'active' }}
                            </span>
                        </td>
                        <td class="text-slate-400 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                   class="text-xs text-blue-400 hover:text-blue-300 transition-colors px-2 py-1 rounded bg-blue-500/5 hover:bg-blue-500/10">
                                    ✏️ Sửa
                                </a>
                                @if(!$user->hasRole('admin') || \App\Models\User::role('admin')->count() > 1)
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                          onsubmit="return confirm('Xóa người dùng {{ $user->name }}?')">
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
                        <td colspan="7" class="text-center text-slate-500 py-8">Không tìm thấy người dùng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="p-4 border-t border-slate-800/50">
            <div class="admin-pagination justify-center">
                {{ $users->links() }}
            </div>
        </div>
    @endif
</div>

@endsection
