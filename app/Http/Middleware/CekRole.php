<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// ==== BERSAMA (dipakai semua modul) ====
class CekRole
{
    /**
     * "Petugas ruang VIP": cek role user sebelum boleh masuk.
     * Contoh pemakaian di route: ->middleware('role:admin')
     *                            ->middleware('role:admin,doctor,nurse')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()?->role, $roles, true)) {
            return redirect()->route('dashboard')
                ->with('error', 'Access denied! This feature is only for: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
