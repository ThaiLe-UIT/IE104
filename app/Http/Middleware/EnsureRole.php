<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Admin khoá tài khoản khi người dùng đang đăng nhập
        if ($user->is_locked) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => 'Tài khoản của bạn đã bị khoá.']);
        }

        abort_unless($user->role->value === $role, 403, 'Bạn không có quyền truy cập trang này.');

        return $next($request);
    }
}
