@extends('layouts.admin')

@section('title', 'Thêm người dùng — Admin')
@section('page-title', 'Thêm người dùng')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Tên người dùng</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="admin-input w-full @error('name') border-red-500 @enderror">
                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="admin-input w-full @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Mật khẩu</label>
                <input type="password" name="password" required
                       class="admin-input w-full @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password Confirmation --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required class="admin-input w-full">
            </div>

            {{-- Role --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-1">Vai trò</label>
                <select name="role" required class="admin-select w-full @error('role') border-red-500 @enderror">
                    <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                    <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-1">Trạng thái</label>
                <select name="status" class="admin-select w-full">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="banned">Banned</option>
                </select>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="admin-btn-primary">💾 Lưu</button>
                <a href="{{ route('admin.users.index') }}" class="admin-btn-secondary text-sm">← Quay lại</a>
            </div>
        </form>
    </div>
</div>

@endsection
