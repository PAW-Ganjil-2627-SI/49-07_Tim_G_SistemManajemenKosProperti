<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    // Pemakaian di route: ->middleware('role:admin') atau ->middleware('role:admin,staff')
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // Sudah login tapi role tidak cocok -> 403
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk aksi ini.');
        }

        return $next($request);
    }
}
