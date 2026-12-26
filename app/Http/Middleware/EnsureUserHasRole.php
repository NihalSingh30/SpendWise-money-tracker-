<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    // Dipakai di route sebagai role:admin atau role:user.
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()->role === $role) {
            return $next($request);
        }

        // Admin tidak punya halaman keuangan pribadi, jadi dibawa ke halamannya sendiri.
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        abort(403);
    }
}
