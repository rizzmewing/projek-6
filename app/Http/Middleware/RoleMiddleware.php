<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next, $role)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->role !== $role) {
        // Jangan redirect ke /login lagi → bisa bikin loop
        abort(403, 'Unauthorized.');
    }

    return $next($request);

    }
}
