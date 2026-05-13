<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // cek login
        if (!auth()->check()) {

            return redirect('/login');
        }

        // cek role
        if (auth()->user()->role != $role) {

            abort(403);
        }

        return $next($request);
    }
}