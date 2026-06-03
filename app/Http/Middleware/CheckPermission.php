<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    /**
     * Handle an incoming request.
     * Check if the authenticated user has the specified permission(s).
     */
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        $user = Auth::user();

        if (!$user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chưa đăng nhập',
                ], 401);
            }
            return redirect()->route('login');
        }

        foreach ($permissions as $permission) {
            if (!$user->can($permission)) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền thực hiện thao tác này',
                    ], 403);
                }
                return redirect()->route('app.index')
                    ->withErrors(['error' => 'Bạn không có quyền truy cập trang này.']);
            }
        }

        return $next($request);
    }
}