<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman pengelola.');
        }

        if (! in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Akses ditolak. Akun Anda tidak memiliki hak akses pengelola.');
        }

        return $next($request);
    }
}