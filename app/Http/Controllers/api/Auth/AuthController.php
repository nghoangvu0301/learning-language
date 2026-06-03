<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Please check your email to verify your account before logging in.',
            'user'    => $result['user'],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->input('email'),
                $request->input('password')
            );

            return response()->json([
                'success'      => true,
                'message'      => 'Login successful',
                'user'         => $result['user']->only(['id', 'name', 'email', 'avatar', 'status']),
                'role'         => $result['user']->getRoleNames()->first(),
            ])->withCookie($this->accessCookie($result['accessToken']))
              ->withCookie($this->refreshCookie($result['refreshToken']));

        } catch (\RuntimeException $e) {
            $statusCode = $e->getCode() ?: 401;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $statusCode);
        }
    }

    public function redirectToGoogle(): JsonResponse
    {
        $url = Socialite::driver('google')
            ->stateless()
            ->redirect()
            ->getTargetUrl();

        return response()->json(['url' => $url]);
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $socialUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            $errorUrl = config('app.url') . '/login?error=' . urlencode('Google authentication failed: ' . $e->getMessage());
            return redirect($errorUrl);
        }

        try {
            $result = $this->authService->handleGoogleCallback($socialUser);
        } catch (\Exception $e) {
            $errorUrl = config('app.url') . '/login?error=' . urlencode($e->getMessage());
            return redirect($errorUrl);
        }

        $frontendUrl = config('app.url') . '/app/english';

        return redirect($frontendUrl)
            ->withCookie($this->accessCookie($result['accessToken']))
            ->withCookie($this->refreshCookie($result['refreshToken']));
    }

    public function me(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'user'        => $user,
            'role'        => $user->getRoleNames()->first(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ]);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ])->withCookie(cookie()->forget('jwt_access_token'))
          ->withCookie(cookie()->forget('jwt_refresh_token'));
    }

    public function refresh(Request $request): JsonResponse
    {
        $refreshTokenStr = $request->cookie('jwt_refresh_token') ?? $request->input('refresh_token');

        if (!$refreshTokenStr) {
            return response()->json([
                'success' => false,
                'message' => 'Refresh token not provided',
            ], 401);
        }

        try {
            $result = $this->authService->refresh($refreshTokenStr);

            return response()->json([
                'success'       => true,
                'message'       => 'Token refreshed successfully',
            ])->withCookie($this->accessCookie($result['accessToken']))
              ->withCookie($this->refreshCookie($result['refreshToken']));

        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getCode() ?: 401);
        }
    }

    private function accessCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        $secure = str_starts_with(config('app.url'), 'https');
        return cookie('jwt_access_token', $token, config('jwt.ttl', 60), '/', null, $secure, true, false, 'Lax');
    }

    private function refreshCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        $secure = str_starts_with(config('app.url'), 'https');
        return cookie('jwt_refresh_token', $token, config('jwt.refresh_ttl', 20160), '/', null, $secure, true, false, 'Lax');
    }
}