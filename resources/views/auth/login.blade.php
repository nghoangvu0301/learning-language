@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')

<h2 class="text-2xl font-black text-white mb-1">Chào mừng trở lại! 👋</h2>
<p class="text-slate-400 text-sm mb-8">Đăng nhập để tiếp tục học</p>

{{-- Error & Success Messages --}}
<div id="error-message" class="hidden bg-red-900/30 border border-red-800/50 text-red-400 rounded-xl px-4 py-3 mb-6 text-sm"></div>
<div id="success-message" class="hidden bg-green-900/30 border border-green-800/50 text-green-400 rounded-xl px-4 py-3 mb-6 text-sm"></div>

{{-- Google OAuth Button --}}
<button id="google-login-btn"
        class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-100 text-gray-800 font-bold py-3 rounded-xl transition-all text-sm border border-slate-200 shadow-sm hover:shadow-md mb-6">
    <svg class="w-5 h-5" viewBox="0 0 24 24">
        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
    </svg>
    Đăng nhập với Google
</button>

{{-- Divider --}}
<div class="flex items-center gap-3 mb-6">
    <div class="flex-1 h-px bg-slate-800"></div>
    <span class="text-xs text-slate-500 font-medium">HOẶC</span>
    <div class="flex-1 h-px bg-slate-800"></div>
</div>

{{-- Login Form --}}
<form id="login-form" class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-slate-300 mb-1.5">Email</label>
        <input type="email" id="email" value="admin@example.com" required autofocus
               placeholder="your@email.com"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label class="block text-sm font-semibold text-slate-300">Mật khẩu</label>
            <a href="{{ route('password.request') }}"
               class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                Quên mật khẩu?
            </a>
        </div>
        <input type="password" id="password" value="password" required
               placeholder="••••••••"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" id="remember" class="w-4 h-4 accent-blue-500 rounded bg-slate-800 border-slate-600">
        <label for="remember" class="text-sm text-slate-400">Ghi nhớ đăng nhập</label>
    </div>

    <button type="submit" id="login-btn"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-colors text-base shadow-sm hover:shadow-[0_4px_12px_rgba(59,130,246,0.4)] disabled:opacity-50 disabled:cursor-not-allowed">
        Đăng nhập →
    </button>
</form>

<p class="text-center text-sm text-slate-500 mt-6">
    Chưa có tài khoản?
    <a href="{{ route('register') }}" class="text-blue-400 font-bold hover:text-blue-300 transition-colors">
        Đăng ký ngay
    </a>
</p>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('login-form');
    const googleBtn = document.getElementById('google-login-btn');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const btn = document.getElementById('login-btn');
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');

    // CSRF token từ Laravel (cần cho POST request qua Session)
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function showError(msg) {
        errorDiv.textContent = msg;
        errorDiv.classList.remove('hidden');
        successDiv.classList.add('hidden');
    }

    function showSuccess(msg) {
        successDiv.textContent = msg;
        successDiv.classList.remove('hidden');
        errorDiv.classList.add('hidden');
    }

    function setLoading(isLoading) {
        btn.disabled = isLoading;
        btn.innerHTML = isLoading ? '<span class="inline-block animate-spin">⏳</span> Đang xử lý...' : 'Đăng nhập →';
    }

    // ─── Google OAuth ────────────────────────────────────────────────────────
    // Redirect thẳng sang route web /auth/google → tạo Session sau OAuth
    googleBtn.addEventListener('click', function () {
        window.location.href = '{{ route("auth.google") }}';
    });

    // ─── Traditional Login (POST đến Web Route → tạo Session) ───────────────
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const remember = document.getElementById('remember')?.checked;

        if (!email || !password) {
            showError('Vui lòng nhập email và mật khẩu.');
            return;
        }

        setLoading(true);
        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');

        try {
            // Gọi /login (web route) thay vì /api/auth/login
            // Web route tạo Session → an toàn, không cần token trong localStorage
            const response = await fetch('/login', {
                method: 'POST',
                credentials: 'same-origin', // Gửi session cookie
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken, // Bắt buộc cho POST web route
                },
                body: JSON.stringify({ email, password, remember })
            });

            const data = await response.json();

            if (data.success === false && data.require_verify) {
                // Email chưa xác thực → hiển thị nút gửi lại
                errorDiv.innerHTML = '<p class="mb-2">' + data.message + '</p>' +
                    '<div class="mt-3 flex gap-2"><input type="email" id="resend-email-input" value="' + email + '" class="flex-1 bg-slate-800 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white outline-none">' +
                    '<button id="resend-verify-btn" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2 rounded-lg transition-colors">Gửi lại</button></div>';
                errorDiv.classList.remove('hidden');
                successDiv.classList.add('hidden');
                setLoading(false);

                document.getElementById('resend-verify-btn')?.addEventListener('click', async function () {
                    const emailToResend = document.getElementById('resend-email-input')?.value.trim();
                    if (!emailToResend) { showError('Vui lòng nhập email.'); return; }
                    try {
                        const res = await fetch('/api/email/verification-notification', {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ email: emailToResend })
                        });
                        const resData = await res.json();
                        resData.success ? showSuccess(resData.message) : showError(resData.message || 'Không thể gửi email xác thực.');
                    } catch (e) {
                        showError('Lỗi kết nối: ' + e.message);
                    }
                });
                return;
            }

            if (data.success) {
                showSuccess('Đăng nhập thành công! Đang chuyển hướng...');
                // Session đã được tạo bởi server, chỉ cần redirect
                window.location.href = data.redirect || '/app/english';
            } else {
                showError(data.message || 'Đăng nhập thất bại');
            }
        } catch (error) {
            showError('Có lỗi xảy ra, vui lòng thử lại');
        } finally {
            setLoading(false);
        }
    });
});
</script>
@endpush