<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

   public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Ketat Data Registrasi Mahasiswa Polmed
        $request->validate([
            'nim'           => ['required', 'string', 'max:20', 'unique:users,nim'],
            'nama'          => ['required', 'string', 'max:255'],
            'email_kampus'  => [
                'required', 
                'string', 
                'lowercase', 
                'email', 
                'max:255', 
                'unique:users,email_kampus',
                'regex:/^[a-zA-Z0-9._%+-]+@students\.polmed\.ac\.id$/i', // Wajib domain @students.polmed.ac.id
            ],
            'jenjang'       => ['required', 'in:D3,D4'], // Hanya D3 dan D4
            'jurusan'       => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'string', 'max:150'],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email_kampus.regex' => 'Email harus menggunakan domain resmi mahasiswa Polmed (@students.polmed.ac.id).',
            'nim.unique'         => 'NIM ini sudah terdaftar di dalam sistem.',
            'jenjang.in'         => 'Pilihan jenjang yang diizinkan hanya D3 atau D4.',
        ]);

        // 2. Simpan Data Permanen Mahasiswa Polmed
        $user = User::create([
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'email_kampus'  => $request->email_kampus,
            'password'      => Hash::make($request->password),
            'jenjang'       => $request->jenjang,
            'jurusan'       => $request->jurusan,
            'program_studi' => $request->program_studi,
            'role'          => 'user',
        ]);

        event(new Registered($user));
        Auth::login($user);

        // 3. Arahkan mahasiswa ke perekaman biometrik wajah
        return redirect()->route('face.register.form');
    }
}