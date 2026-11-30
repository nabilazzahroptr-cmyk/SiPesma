<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'user');

        $query = User::with('service')->where('role', $role);

        // 1. Pencarian Nama, NIM, atau Email
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('email_kampus', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            });
        }

        // 2. Filter Status Akun (Aktif / Nonaktif)
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        // 3. Filter Spesifik per Tab (Prodi untuk Mahasiswa / Divisi untuk Admin)
        if ($role === 'user' && $request->filled('prodi')) {
            $query->where('program_studi', $request->prodi);
        } elseif ($role === 'admin' && $request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $accounts = $query->latest()->paginate(15)->withQueryString();

        $prodiList = User::where('role', 'user')
            ->whereNotNull('program_studi')
            ->distinct()
            ->pluck('program_studi');

        $services = Service::orderBy('name')->get();
        $totalMahasiswaTab = User::where('role', 'user')->count();
        $totalAdminTab = User::where('role', 'admin')->count();

        return view('superadmin.accounts.index', compact(
            'accounts',
            'role',
            'prodiList',
            'services',
            'totalMahasiswaTab',
            'totalAdminTab'
        ));
    }

    public function resetPassword(Request $request, User $user)
    {
        $newPassword = 'Polmed' . rand(1000, 9999) . '!';

        $user->password = Hash::make($newPassword);
        $user->face_failed_attempts = 0;
        $user->face_lockout_until = null;
        $user->save();

        return back()->with('password_reset', [
            'nama'     => $user->nama,
            'email'    => $user->email_kampus,
            'password' => $newPassword,
        ]);
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = !($user->is_active ?? true);
        $user->save();

        // Jika dinonaktifkan, keluarkan sesi aktif pengguna tersebut secara langsung
        if (!$user->is_active) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $statusLabel = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';
        return back()->with('success', "Akun {$user->nama} berhasil {$statusLabel}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Akun berhasil dihapus dari sistem.');
    }
}