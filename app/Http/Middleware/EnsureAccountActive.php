<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Tài khoản đang đăng nhập mà status ≠ active (bị Admin khóa...) thì đăng xuất
// ở lần yêu cầu kế tiếp (C01, TC04, docs/04 mục 8.3 bước 6; GT 8.1.2, 8.2.2)
class EnsureAccountActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $message = $user?->inactiveMessage();

        if ($message === null) {
            return $next($request);
        }

        // logout() cũng xóa cookie "Ghi nhớ" nên không tự đăng nhập lại được
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // AJAX ($.ajax, fetch, XHR upload) nhận JSON, không nhận HTML trang đăng nhập
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'code' => 'ACCOUNT_INACTIVE'], 401);
        }

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
