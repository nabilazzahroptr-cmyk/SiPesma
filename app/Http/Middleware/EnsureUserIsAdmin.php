<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Tolak jika belum login atau bukan admin divisi
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Akses Ditolak! Halaman ini hanya untuk Petugas Admin Divisi.');
        }

        return $next($request);
    }
}