<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailVerificationController extends Controller
{
    /**
     * Gửi lại email xác thực (không cần token, chỉ cần email)
     * Route này là public để user chưa login vẫn gửi lại được
     */
    public function sendVerificationEmail(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email không tồn tại trong hệ thống.',
            ], 404);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'success' => false,
                'message' => 'Email của bạn đã được xác thực. Vui lòng đăng nhập.',
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'success' => true,
            'message' => 'Email xác thực đã được gửi lại! Vui lòng kiểm tra hộp thư đến (hoặc thư mục Spam).',
        ]);
    }

    /**
     * Xác thực email qua link (từ notification)
     * Auto login + redirect vào app ngay sau khi xác thực
     */
    public function verify(Request $request, $id, $hash)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return redirect('/login')->with('error', 'Liên kết xác thực không hợp lệ.');
        }

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect('/login')->with('error', 'Liên kết xác thực không hợp lệ.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        // Tạo JWT Token cho API
        $accessToken = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
        $secure = str_starts_with(config('app.url'), 'https');
        $accessCookie = cookie('jwt_access_token', $accessToken, config('jwt.ttl', 60), '/', null, $secure, true, false, 'Lax');

        // Tạo Refresh Token cho API
        $refreshTokenStr = \Illuminate\Support\Str::random(128);
        \App\Models\RefreshToken::create([
            'user_id' => $user->id,
            'refresh_token' => $refreshTokenStr,
            'expires_at' => now()->addMinutes(config('jwt.refresh_ttl', 20160)),
            'is_revoked' => false,
        ]);
        $refreshCookie = cookie('jwt_refresh_token', $refreshTokenStr, config('jwt.refresh_ttl', 20160), '/', null, $secure, true, false, 'Lax');

        // Tạo Web Session (Route này giờ nằm ở web.php nên có thể gọi StartSession)
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/app/english')->with('success', 'Xác thực email thành công!')
            ->withCookie($accessCookie)
            ->withCookie($refreshCookie);
    }

    /**
     * Kiểm tra trạng thái xác thực email
     */
    public function status(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'verified' => false,
                'message' => 'Chưa đăng nhập.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'verified' => $user->hasVerifiedEmail(),
            'email' => $user->email,
            'message' => $user->hasVerifiedEmail()
                ? 'Email đã được xác thực.'
                : 'Email chưa được xác thực.',
        ]);
    }
}