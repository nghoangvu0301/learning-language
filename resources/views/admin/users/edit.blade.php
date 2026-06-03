@extends('layouts.admin')

@section('title', 'Sửa người dùng — Admin')
@section('page-title', 'Sửa người dùng: ' . $user->name)

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Tên người dùng</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="admin-input w-full @error('name') border-red-500 @enderror">
                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="admin-input w-full @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password (optional) --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Mật khẩu mới <span class="text-slate-500">(để trống nếu không đổi)</span></label>
                <input type="password" name="password" class="admin-input w-full @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Xác nhận mật khẩu mới</label>
                <input type="password" name="password_confirmation" class="admin-input w-full">
            </div>

            {{-- Role --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Vai trò</label>
                <select name="role" class="admin-select w-full @error('role') border-red-500 @enderror">
                    <option value="student" {{ $user->hasRole('student') ? 'selected' : '' }}>Student</option>
                    <option value="teacher" {{ $user->hasRole('teacher') ? 'selected' : '' }}>Teacher</option>
                    <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-1">Trạng thái</label>
                <select name="status" class="admin-select w-full">
                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="admin-btn-primary">💾 Cập nhật</button>
                <a href="{{ route('admin.users.index') }}" class="admin-btn-secondary text-sm">← Quay lại</a>
            </div>
        </form>
    </div>
</div>

@endsection