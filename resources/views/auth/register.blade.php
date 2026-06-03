@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')

<h2 class="text-2xl font-black text-white mb-1">Tạo tài khoản miễn phí 🌸</h2>
<p class="text-slate-400 text-sm mb-8">Bắt đầu hành trình học ngôn ngữ của bạn</p>

{{-- Error & Success Messages --}}
<div id="error-message" class="hidden bg-red-900/30 border border-red-800/50 text-red-400 rounded-xl px-4 py-3 mb-6 text-sm"></div>
<div id="success-message" class="hidden bg-green-900/30 border border-green-800/50 text-green-400 rounded-xl px-4 py-3 mb-6 text-sm"></div>

{{-- Google OAuth Button --}}
<button id="google-register-btn"
        class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-100 text-gray-800 font-bold py-3 rounded-xl transition-all text-sm border border-slate-200 shadow-sm hover:shadow-md mb-6">
    <svg class="w-5 h-5" viewBox="0 0 24 24">
        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
    </svg>
    Đăng ký với Google
</button>

{{-- Divider --}}
<div class="flex items-center gap-3 mb-6">
    <div class="flex-1 h-px bg-slate-800"></div>
    <span class="text-xs text-slate-500 font-medium">HOẶC</span>
    <div class="flex-1 h-px bg-slate-800"></div>
</div>

{{-- Register Form --}}
<form id="register-form" class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-slate-300 mb-1.5">Họ tên</label>
        <input type="text" id="name" required autofocus
               placeholder="Nguyễn Văn A"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-300 mb-1.5">Email</label>
        <input type="email" id="email" required
               placeholder="your@email.com"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-300 mb-1.5">Mật khẩu</label>
        <input type="password" id="password" required minlength="8"
               placeholder="Tối thiểu 8 ký tự"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-300 mb-1.5">Xác nhận mật khẩu</label>
        <input type="password" id="password_confirmation" required
               placeholder="Nhập lại mật khẩu"
               class="w-full bg-slate-800 border-2 border-slate-700 focus:border-blue-500 rounded-xl px-4 py-3 text-sm outline-none transition-colors placeholder-slate-500 text-white">
    </div>

    <button type="submit" id="register-btn"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-colors text-base shadow-sm hover:shadow-[0_4px_12px_rgba(59,130,246,0.4)] disabled:opacity-50 disabled:cursor-not-allowed">
        Tạo tài khoản 🚀
    </button>
</form>

<p class="text-center text-sm text-slate-500 mt-6">
    Đã có tài khoản?
    <a href="{{ route('login') }}" class="text-blue-400 font-bold hover:text-blue-300 transition-colors">
        Đăng nhập
    </a>
</p>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');
    const googleBtn = document.getElementById('google-register-btn');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const btn = document.getElementById('register-btn');
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');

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
        btn.innerHTML = isLoading ? '<span class="inline-block animate-spin">⏳</span> Đang xử lý...' : 'Tạo tài khoản 🚀';
    }

    // ─── Google OAuth ────────────────────────────────────────────────────────
    googleBtn.addEventListener('click', async function () {
        try {
            const response = await fetch('/api/auth/google');
            const data = await response.json();
            if (data.url) {
                window.location.href = data.url;
            } else {
                showError('Không thể kết nối Google. Vui lòng thử lại sau.');
            }
        } catch (err) {
            showError('Lỗi kết nối: ' + err.message);
        }
    });

    // ─── Traditional Register ────────────────────────────────────────────────
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const password_confirmation = passwordConfirmInput.value;

        // Client-side validation
        if (!name) { showError('Vui lòng nhập họ tên.'); return; }
        if (!email) { showError('Vui lòng nhập email.'); return; }
        if (password.length < 8) { showError('Mật khẩu phải có ít nhất 8 ký tự.'); return; }
        if (password !== password_confirmation) { showError('Mật khẩu xác nhận không khớp.'); return; }

        setLoading(true);
        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');

        try {
            const response = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ name, email, password, password_confirmation })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản trước khi đăng nhập.');

                setTimeout(() => {
                    window.location.href = '/login?message=' + encodeURIComponent('Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.');
                }, 2000);
            } else {
                const errors = data.errors;
                let errorText = '';
                if (errors) {
                    for (const key in errors) {
                        errorText += errors[key][0] + '\n';
                    }
                } else {
                    errorText = data.message || 'Đăng ký thất bại';
                }
                showError(errorText);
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