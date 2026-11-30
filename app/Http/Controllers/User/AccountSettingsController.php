<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- 1. Import Model User
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountSettingsController extends Controller
{
    public function index()
    {
        // 2. Gunakan User::findOrFail(Auth::id()) agar VS Code mengenali fungsi model
        $user = User::findOrFail(Auth::id());
        $loginLogs = LoginLog::where('user_id', $user->id)->latest()->take(10)->get();

        return view('user.settings', compact('user', 'loginLogs'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak cocok.']);
        }

        $user->password = Hash::make($request->password);
        $user->save(); // <-- Tidak akan ada garis merah lagi

        return back()->with('success_password', 'Password akun Anda berhasil diperbarui!');
    }

    public function updateLockoutDuration(Request $request)
    {
        $request->validate([
            'lockout_duration_minutes' => 'required|in:5,10,15,30',
        ]);

        $user = User::findOrFail(Auth::id());
        $user->lockout_duration_minutes = $request->lockout_duration_minutes;
        $user->save(); // <-- Tidak akan ada garis merah lagi

        return back()->with('success_lockout', 'Pengaturan waktu penalti biometrik diperbarui!');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'confirm_password' => 'required',
        ]);

        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->confirm_password, $user->password)) {
            return back()->withErrors(['confirm_password' => 'Password salah. Akun gagal dihapus.']);
        }

        Auth::logout();
        $user->delete(); // <-- Tidak akan ada garis merah lagi

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Akun Anda telah berhasil dihapus secara permanen.');
    }
}