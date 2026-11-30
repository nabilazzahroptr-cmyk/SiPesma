<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email_kampus' => 'required|email',
            'password'     => 'required|string',
        ]);

        $user = User::where('email_kampus', $request->email_kampus)
            ->where('role', 'admin') // HANYA BISA DIAKSES OLEH ROLE ADMIN
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email_kampus' => 'Akses ditolak! Kredensial Admin tidak valid.']);
        }

        if (! ($user->is_active ?? true)) {
            return back()->withErrors(['email_kampus' => 'Akun Admin Anda sedang dinonaktifkan oleh Superadmin.']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->save();

        LoginLog::create([
            'user_id'      => $user->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'login_method' => 'password',
            'status'       => 'success',
        ]);

        return redirect()->route('admin.dashboard');
    }
}