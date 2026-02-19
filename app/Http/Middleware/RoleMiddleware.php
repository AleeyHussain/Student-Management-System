<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next, $role)
{
    if (!$request->user()) {
        return redirect('/login');
    }

    // ADMIN BYPASS: Allow admin to see everything
    if ($request->user()->role === 'admin') {
        return $next($request);
    }

    // Check if user has the specific required role
    if ($request->user()->role !== $role) {
        abort(403, 'Unauthorized');
    }

    return $next($request);
}


}
