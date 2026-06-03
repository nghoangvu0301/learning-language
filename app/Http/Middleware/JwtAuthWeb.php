<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\RefreshToken;
use Illuminate\Support\Str;

class JwtAuthWeb
{
    /**
     * Authenticate the request using JWT token from cookie or Bearer header.
     * Automatically refreshes the token if expired and a refresh token is available.
     */
    public function handle(Request $request, Closure $next)
    {
        $accessToken = $request->cookie('jwt_access_token') ?? $request->bearerToken();
        $refreshTokenStr = $request->cookie('jwt_refresh_token');

        if (!$accessToken) {
            return $this->redirectToLogin($request, 'Please log in (missing token)');
        }

        try {
            $user = JWTAuth::setToken($accessToken)->authenticate();

            if (!$user) {
                return $this->redirectToLogin($request);
            }

            \Illuminate\Support\Facades\Auth::setUser($user);

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            if ($refreshTokenStr) {
                $refreshed = $this->attemptRefreshToken($refreshTokenStr, $request);
                if ($refreshed) {
                    return $next($request);
                }
            }
            return $this->redirectToLogin($request, 'Session expired, please log in again');

        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return $this->redirectToLogin($request, 'Invalid token, please log in again');

        } catch (\Exception $e) {
            return $this->redirectToLogin($request, 'Authentication error');
        }

        return $next($request);
    }

    private function attemptRefreshToken(string $refreshTokenStr, Request $request): bool
    {
        try {
            $refreshToken = RefreshToken::where('refresh_token', $refreshTokenStr)
                                        ->valid()
                                        ->first();

            if (!$refreshToken) {
                return false;
            }

            $user = $refreshToken->user;
            if (!$user) {
                return false;
            }

            $refreshToken->update(['is_revoked' => true]);

            $newAccessToken = JWTAuth::fromUser($user);
            $newRefreshTokenStr = Str::random(128);

            RefreshToken::create([
                'user_id' => $user->id,
                'refresh_token' => $newRefreshTokenStr,
                'expires_at' => now()->addMinutes(config('jwt.refresh_ttl', 20160)),
                'is_revoked' => false,
            ]);

            $secure = str_starts_with(config('app.url'), 'https');

            $accessCookie = cookie(
                'jwt_access_token',
                $newAccessToken,
                config('jwt.ttl', 60),
                '/',
                null,
                $secure,
                true,
                false,
                'Lax'
            );

            $refreshCookie = cookie(
                'jwt_refresh_token',
                $newRefreshTokenStr,
                config('jwt.refresh_ttl', 20160),
                '/',
                null,
                $secure,
                true,
                false,
                'Lax'
            );

            cookie()->queue($accessCookie);
            cookie()->queue($refreshCookie);
            \Illuminate\Support\Facades\Auth::setUser($user);

            return true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Refresh token error: ' . $e->getMessage());
            return false;
        }
    }

    private function redirectToLogin(Request $request, string $message = 'Please log in')
    {
        cookie()->queue(cookie()->forget('jwt_access_token'));
        cookie()->queue(cookie()->forget('jwt_refresh_token'));

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 401);
        }

        return redirect()->route('login')->withErrors(['error' => $message]);
    }
}