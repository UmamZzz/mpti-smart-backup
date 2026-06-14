<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        // Belum login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Role tidak sesuai
        if (!in_array($request->user()->role, $roles)) {

            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Anda tidak memiliki akses ke halaman ini.'
                );
        }

        return $next($request);
    }
}