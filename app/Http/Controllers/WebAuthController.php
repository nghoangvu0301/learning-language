<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WebAuthController extends Controller
{
    /**
     * Xử lý đăng nhập qua Web Form (tạo Session chuẩn Laravel).
     * KHÔNG dùng JWT ở đây → Web dùng Session.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Tài khoản đăng ký qua Google, không có password
        if ($user && is_null($user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản này được tạo qua Google. Vui lòng đăng nhập bằng nút "Đăng nhập với Google".',
            ], 401);
        }

        // Kiểm tra email đã xác thực chưa
        if ($user && is_null($user->email_verified_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng xác thực email trước khi đăng nhập.',
                'require_verify' => true,
            ], 403);
        }

        // Thử đăng nhập → tạo Session
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Tạo JWT token cho các API AJAX calls của Web
            $accessToken = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
            $secure = str_starts_with(config('app.url'), 'https');
            
            $accessCookie = cookie('jwt_access_token', $accessToken, config('jwt.ttl', 60), '/', null, $secure, true, false, 'Lax');
            
            // Tạo thêm refresh token để tự động gia hạn (tránh bị văng sau 60 phút)
            $refreshTokenStr = \Illuminate\Support\Str::random(128);
            \App\Models\RefreshToken::create([
                'user_id' => $user->id,
                'refresh_token' => $refreshTokenStr,
                'expires_at' => now()->addMinutes(config('jwt.refresh_ttl', 20160)),
                'is_revoked' => false,
            ]);
            $refreshCookie = cookie('jwt_refresh_token', $refreshTokenStr, config('jwt.refresh_ttl', 20160), '/', null, $secure, true, false, 'Lax');

            return response()->json([
                'success'  => true,
                'message'  => 'Đăng nhập thành công',
                'user'     => $user->only(['id', 'name', 'email', 'avatar']),
                'role'     => $user->getRoleNames()->first(),
                'redirect' => '/app/english',
            ])->withCookie($accessCookie)->withCookie($refreshCookie);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email hoặc mật khẩu không đúng.',
        ], 401);
    }

    /**
     * Đăng xuất Web (xoá Session + xoá JWT cookies + xoá session cookie).
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Revoke refresh tokens nếu có
        if ($user) {
            \App\Models\RefreshToken::where('user_id', $user->id)
                ->where('is_revoked', false)
                ->update(['is_revoked' => true]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Xoá toàn bộ cookies liên quan đến auth
        // QUAN TRỌNG: Xoá cả session cookie (laravel_session) vì dù session đã invalidate
        // nhưng cookie vẫn còn trên trình duyệt → guest middleware vẫn đọc được session cũ
        // và redirect user về trang chủ thay vì hiển thị login page
        $sessionCookieName = config('session.cookie', 'laravel_session');
        $secure = str_starts_with(config('app.url'), 'https');
        
        return redirect('/login')
            ->withCookie(cookie()->forget('jwt_access_token'))
            ->withCookie(cookie()->forget('jwt_refresh_token'))
            ->withCookie(cookie()->forget($sessionCookieName));
    }

    /**
     * Xử lý Google OAuth Callback (tạo Session sau khi OAuth thành công).
     * Route này nằm trong web.php → có CSRF + Session.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $socialUser = \Laravel\Socialite\Facades\Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect('/login?error=' . urlencode('Xác thực Google thất bại: ' . $e->getMessage()));
        }

        // Tìm hoặc tạo user
        $user = User::where('google_id', $socialUser->getId())->first();

        if (!$user) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                // Liên kết Google với tài khoản đã có
                $user->update([
                    'google_id'         => $socialUser->getId(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                    'avatar'            => $user->avatar ?? $socialUser->getAvatar(),
                ]);
            } else {
                // Tạo tài khoản mới
                $name = $socialUser->getName() ?? explode('@', $socialUser->getEmail())[0];
                $user = User::create([
                    'name'              => $name,
                    'email'             => $socialUser->getEmail(),
                    'google_id'         => $socialUser->getId(),
                    'password'          => null,
                    'email_verified_at' => now(),
                    'avatar'            => $socialUser->getAvatar(),
                    'status'            => 'active',
                ]);
                $user->assignRoleForAllGuards('student');
            }
        }

        // Tạo Session chuẩn Laravel
        Auth::login($user);
        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        // Tạo JWT token cho các API AJAX calls của Web
        $accessToken = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
        $secure = str_starts_with(config('app.url'), 'https');
        
        $accessCookie = cookie('jwt_access_token', $accessToken, config('jwt.ttl', 60), '/', null, $secure, true, false, 'Lax');

        // Tạo thêm refresh token để tự động gia hạn
        $refreshTokenStr = \Illuminate\Support\Str::random(128);
        \App\Models\RefreshToken::create([
            'user_id' => $user->id,
            'refresh_token' => $refreshTokenStr,
            'expires_at' => now()->addMinutes(config('jwt.refresh_ttl', 20160)),
            'is_revoked' => false,
        ]);
        $refreshCookie = cookie('jwt_refresh_token', $refreshTokenStr, config('jwt.refresh_ttl', 20160), '/', null, $secure, true, false, 'Lax');

        return redirect('/app/english')->withCookie($accessCookie)->withCookie($refreshCookie);
    }
}
