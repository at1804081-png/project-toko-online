<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
{
    // Pastikan user sudah login DAN memiliki role 'admin'
    // Cek di database apakah kolomnya bernama 'role' atau 'is_admin'
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

    // Jika tidak memenuhi syarat, lempar error 403
    abort(403, 'Unauthorized Action.');
}
}
