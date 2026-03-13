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
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Pastikan user sudah login dan punya role yang sesuai
        if (!auth()->check() || auth()->user()->role !== $role) {
            abort(403, 'unauthorized');
        }

        return $next($request);
    }
}
