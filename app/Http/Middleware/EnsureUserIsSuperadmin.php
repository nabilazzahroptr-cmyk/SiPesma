<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Tolak jika belum login atau bukan superadmin
        if (! $request->user() || ! $request->user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak! Halaman ini hanya untuk Superadmin.');
        }

        return $next($request);
    }
}