@extends('layouts.auth')

@section('title', 'Đang xử lý đăng nhập...')

@section('content')

<div class="text-center py-12">
    <div class="inline-block w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mb-6"></div>
    <h2 class="text-xl font-bold text-white mb-2">Đang xử lý đăng nhập...</h2>
    <p class="text-slate-400 text-sm">Vui lòng chờ trong giây lát</p>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Lấy token từ URL TRƯỚC, xóa history SAU (quan trọng!)
    const params = new URLSearchParams(window.location.search);
    const accessToken = params.get('access_token');
    const refreshToken = params.get('refresh_token');
    const error = params.get('error');

    if (error) {
        window.location.href = '/login?error=' + encodeURIComponent(error);
        return;
    }

    if (!accessToken) {
        window.location.href = '/login?error=' + encodeURIComponent('Không nhận được token từ Google');
        return;
    }

    // Không lưu token vào localStorage để tránh lỗi XSS
    // Cookie jwt_access_token + jwt_refresh_token được set từ PHP redirect
    // (AuthController::handleGoogleCallback)
    
    // Redirect về app
    window.location.href = '/app/english';
});
</script>
@endpush