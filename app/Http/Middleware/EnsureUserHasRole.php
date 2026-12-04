<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request and ensure the authenticated user holds an allowed role.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        if (! in_array($user->role(), $roles, true)) {
            $message = $user->isBendahara()
                ? 'Akses ditolak. Akun Bendahara hanya memiliki hak akses untuk modul Pembukuan (Laporan Keuangan).'
                : 'Akses ditolak. Akun Anda tidak memiliki izin untuk mengakses modul ini.';

            abort(403, $message);
        }

        return $next($request);
    }
}
