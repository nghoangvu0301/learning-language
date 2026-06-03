<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Kiểm tra user có role admin không (cho cả web và api).
     */
    public function handle(Request $request, Closure $next)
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

        if (!$user->hasRole('admin')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ admin mới có quyền truy cập',
                ], 403);
            }
            return redirect()->route('app.index')
                ->withErrors(['error' => 'Chỉ admin mới có quyền truy cập.']);
        }

        return $next($request);
    }
}