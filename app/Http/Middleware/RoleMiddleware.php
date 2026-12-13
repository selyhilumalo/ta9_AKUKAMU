<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Pemakaian: ->middleware('role:admin') atau ->middleware('role:admin,petugas')
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Role Anda (' . $user->role . ') tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
