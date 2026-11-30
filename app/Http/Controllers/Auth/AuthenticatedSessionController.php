<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input Form
        $request->validate([
            'email_kampus' => ['required', 'string', 'email'],
            'password'     => ['required', 'string'],
        ]);

        $credentials = [
            'email_kampus' => $request->email_kampus,
            'password'     => $request->password,
        ];

        // 2. Cek Kredensial Login
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Catat kegagalan ke tabel login_logs jika email terdaftar
            $userTarget = User::where('email_kampus', $request->email_kampus)->first();
            if ($userTarget) {
                LoginLog::create([
                    'user_id'      => $userTarget->id,
                    'ip_address'   => $request->ip(),
                    'user_agent'   => $request->userAgent(),
                    'login_method' => 'password',
                    'status'       => 'failed',
                ]);
            }

            return back()->withErrors([
                'email_kampus' => 'Email kampus atau password yang Anda masukkan salah.',
            ])->onlyInput('email_kampus');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (! ($user->is_active ?? true)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email_kampus' => 'Akun Anda sedang dinonaktifkan oleh Administrator. Silakan hubungi bagian Tata Usaha.',
            ])->onlyInput('email_kampus');
        }

        // 3. Catat login berhasil ke login_logs
        LoginLog::create([
            'user_id'      => $user->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'login_method' => 'password',
            'status'       => 'success',
        ]);

        // 4. Pengalihan Halaman Sesuai Role
        if ($user->role === 'superadmin') {
            return redirect()->intended(route('superadmin.dashboard'));
        }

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika Mahasiswa belum mendaftarkan wajah, arahkan rekam wajah
        if ($user->role === 'user' && empty($user->face_descriptor)) {
            return redirect()->route('face.register.form');
        }

        return redirect()->intended(route('user.home'));

        

        // Jika Mahasiswa belum mendaftarkan wajah, arahkan rekam wajah
        if ($user->role === 'user' && empty($user->face_descriptor)) {
            return redirect()->route('face.register.form');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $role = Auth::user()?->role;

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($role === 'superadmin') {
            return redirect()->route('superadmin.login');
        }

        if ($role === 'admin') {
            return redirect()->route('admin.login');
        }

        return redirect()->route('login');
    }
}