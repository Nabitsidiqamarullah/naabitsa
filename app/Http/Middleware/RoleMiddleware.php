<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // 1. Cek apakah user sudah login
        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user ada di dalam daftar role yang diizinkan (...$roles)
        // Parameter ...$roles akan otomatis menangkap 'admin' dan 'super_admin' sebagai array
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Jika tidak cocok, lempar 403
        abort(403, 'Anda tidak memiliki akses. Role Anda: ' . $user->role);
    }
}