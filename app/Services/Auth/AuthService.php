<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Register a new user with email/password
     */
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'status'   => 'active',
            // email_verified_at = null mặc định → chưa xác thực
        ]);

        $user->assignRoleForAllGuards('student');

        // Gửi email xác thực
        $user->sendEmailVerificationNotification();

        // Không tạo token ở đây → user cần xác thực email trước khi login
        // Nhưng vẫn trả về user để frontend hiển thị thông báo
        return compact('user');
    }

    /**
     * Traditional login with email/password
     *
     * @throws \RuntimeException
     */
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new \RuntimeException('Invalid credentials', 401);
        }

        // Check if user registered via Google (no password set)
        if (is_null($user->password)) {
            throw new \RuntimeException(
                'This account was created via Google. Please log in using the \'Sign in with Google\' button.',
                401
            );
        }

        // Verify password
        if (!Hash::check($password, $user->password)) {
            throw new \RuntimeException('Invalid credentials', 401);
        }

        // Check email verification
        if (is_null($user->email_verified_at)) {
            throw new \RuntimeException(
                'Please verify your email address before logging in.',
                403
            );
        }

        // Generate JWT token
        $accessToken = JWTAuth::fromUser($user);

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);

        $refreshToken = $this->generateRefreshToken($user);

        return compact('user', 'accessToken', 'refreshToken');
    }

    /**
     * Handle Google OAuth callback
     * Account Linking logic:
     *   a) google_id exists → login
     *   b) email exists → link google_id to existing account
     *   c) neither → create new user
     */
    public function handleGoogleCallback(\Laravel\Socialite\Contracts\User $socialUser): array
    {
        // Case a: Existing google_id → login
        $existingUser = User::where('google_id', $socialUser->getId())->first();
        if ($existingUser) {
            $accessToken = JWTAuth::fromUser($existingUser);
            $existingUser->update(['last_login_at' => now(), 'last_login_ip' => request()->ip()]);
            $refreshToken = $this->generateRefreshToken($existingUser);
            return ['user' => $existingUser, 'accessToken' => $accessToken, 'refreshToken' => $refreshToken, 'is_new' => false];
        }

        // Case b: Email exists → link google_id (Account Linking)
        $existingEmailUser = User::where('email', $socialUser->getEmail())->first();
        if ($existingEmailUser) {
            $existingEmailUser->update([
                'google_id'          => $socialUser->getId(),
                'email_verified_at'  => $existingEmailUser->email_verified_at ?? now(),
                'avatar'             => $existingEmailUser->avatar ?? $socialUser->getAvatar(),
            ]);

            $accessToken = JWTAuth::fromUser($existingEmailUser);
            $existingEmailUser->update(['last_login_at' => now(), 'last_login_ip' => request()->ip()]);
            $refreshToken = $this->generateRefreshToken($existingEmailUser);
            return ['user' => $existingEmailUser, 'accessToken' => $accessToken, 'refreshToken' => $refreshToken, 'is_new' => false];
        }

        // Case c: Neither → create new user
        $name = $socialUser->getName() ?? $socialUser->getNickname() ?? explode('@', $socialUser->getEmail())[0];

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

        $accessToken = JWTAuth::fromUser($user);
        $refreshToken = $this->generateRefreshToken($user);

        return ['user' => $user, 'accessToken' => $accessToken, 'refreshToken' => $refreshToken, 'is_new' => true];
    }

    /**
     * Revoke all tokens for logout
     */
    public function logout(): void
    {
        $accessToken = JWTAuth::getToken();
        if ($accessToken) {
            JWTAuth::invalidate($accessToken);
        }

        // Revoke all user's refresh tokens
        RefreshToken::where('user_id', Auth::id())
            ->where('is_revoked', false)
            ->update(['is_revoked' => true]);
    }

    /**
     * Refresh access token using refresh token
     */
    public function refresh(string $refreshTokenStr): array
    {
        $refreshToken = RefreshToken::where('refresh_token', $refreshTokenStr)
            ->valid()
            ->first();

        if (!$refreshToken) {
            throw new \RuntimeException('Refresh token is invalid or expired', 401);
        }

        $user = $refreshToken->user;
        if (!$user) {
            throw new \RuntimeException('User not found', 401);
        }

        // Revoke old refresh token (token rotation)
        $refreshToken->update(['is_revoked' => true]);

        $newAccessToken  = JWTAuth::fromUser($user);
        $newRefreshToken = $this->generateRefreshToken($user);

        return ['accessToken' => $newAccessToken, 'refreshToken' => $newRefreshToken];
    }

    /**
     * Generate a refresh token record
     */
    private function generateRefreshToken(User $user): string
    {
        $token = Str::random(128);

        RefreshToken::create([
            'user_id'       => $user->id,
            'refresh_token' => $token,
            'expires_at'    => now()->addMinutes(config('jwt.refresh_ttl', 20160)),
            'is_revoked'    => false,
        ]);

        return $token;
    }
}