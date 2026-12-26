<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()->role === $role) {
            return $next($request);
        }

        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        abort(403);
    }
}
