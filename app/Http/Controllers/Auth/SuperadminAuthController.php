<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperadminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.superadmin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email_kampus' => 'required|email',
            'password'     => 'required|string',
        ]);

        $user = User::where('email_kampus', $request->email_kampus)
            ->where('role', 'superadmin') // HANYA BISA DIAKSES OLEH SUPERADMIN
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email_kampus' => 'Akses terlarang! Kredensial Superadmin salah.']);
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

        return redirect()->route('superadmin.dashboard');
    }
}