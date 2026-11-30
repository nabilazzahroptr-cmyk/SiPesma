<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Jika Admin/Superadmin mencoba masuk halaman mahasiswa, kembalikan ke dasbor masing-masing
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }

        // Jika akun mahasiswa dinonaktifkan Superadmin, keluarkan otomatis
        if (! ($user->is_active ?? true)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.password')
                ->withErrors(['email_kampus' => 'Akun Anda sedang dinonaktifkan oleh Administrator.']);
        }

        return $next($request);
    }
}