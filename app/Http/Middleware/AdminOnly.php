<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Nếu chưa đăng nhập hoặc không phải admin → chặn
        if (!$user || !$user->is_admin) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập trang này.');
        }

        // Nếu là admin → cho phép đi tiếp
        return $next($request);
    }
}