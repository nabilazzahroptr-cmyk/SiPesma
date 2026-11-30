<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESMA - Login Manual Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf9fd] font-sans antialiased text-gray-800 flex flex-col min-h-screen">

    <!-- HEADER RESMI (SELARAS DENGAN LOGIN WAJAH) -->
    <header class="w-full bg-white border-b border-gray-100 py-3.5 px-6 sm:px-12 flex justify-between items-center shadow-xs">
        <a href="{{ route('login') }}" class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-sm shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-base font-black text-[#5d4ebb] tracking-wide">SIPESMA</span>
        </a>

        <div class="flex items-center space-x-6 text-xs font-bold text-gray-600">
            <a href="{{ route('login') }}" class="hover:text-[#5d4ebb] transition">Scan Wajah</a>
            <a href="{{ route('register') }}" class="hover:text-[#5d4ebb] transition">Registrasi</a>
            <span class="px-3 py-1 bg-purple-50 text-[#5d4ebb] rounded-full border border-purple-100 font-extrabold text-[10px] tracking-wider uppercase">
                Portal Mahasiswa
            </span>
        </div>
    </header>

    <!-- KARTU LOGIN MANUAL MAHASISWA -->
    <main class="flex-1 max-w-lg w-full mx-auto p-4 sm:p-6 my-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sm:p-10">
            <div class="text-center mb-8">
                <span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-[10px] font-black uppercase tracking-wider border border-amber-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                    Opsi Masuk Alternatif
                </span>
                <h1 class="text-2xl font-black text-gray-900 mt-3 leading-tight">Masuk dengan Kata Sandi</h1>
                <p class="text-xs text-gray-400 mt-1">Gunakan email kampus dan kata sandi apabila verifikasi biometrik wajah mengalami kendala.</p>
            </div>

            @if(session('status'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-2xl text-xs font-bold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-2xl text-xs font-bold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.password') }}" class="space-y-5">
                @csrf

                <!-- Input Email Kampus -->
                <div>
                    <label for="email_kampus" class="block text-xs font-bold text-gray-700 mb-1.5">Email Resmi Mahasiswa <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input id="email_kampus" type="email" name="email_kampus" value="{{ old('email_kampus') }}" required autofocus autocomplete="username"
                               placeholder="nama_mahasiswa@students.polmed.ac.id"
                               class="w-full pl-10 pr-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition">
                    </div>
                </div>

                <!-- Input Kata Sandi -->
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition">
                    </div>
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="rounded-md border-purple-200 text-[#5d4ebb] shadow-xs focus:ring-[#5d4ebb]">
                        <span class="ml-2 text-xs font-semibold text-gray-600">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-1 space-y-3">
                    <button type="submit" class="w-full py-4 bg-[#5d4ebb] hover:bg-[#4d3ea3] text-white rounded-2xl font-black text-xs tracking-wide shadow-xl shadow-purple-500/20 transition flex items-center justify-center space-x-2">
                        <span>Masuk ke Portal Mahasiswa</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>

                    <!-- Kembali ke Scan Wajah -->
                    <a href="{{ route('login') }}" class="w-full py-3.5 bg-purple-50 hover:bg-purple-100 text-[#5d4ebb] border border-purple-100 rounded-2xl font-bold text-xs transition flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Kembali ke Verifikasi Wajah</span>
                    </a>
                </div>

                <!-- Tautan Daftar -->
                <div class="text-center pt-2">
                    <a href="{{ route('register') }}" class="text-xs font-bold text-[#5d4ebb] hover:underline transition">
                        Belum punya akun? Daftar Mahasiswa &rarr;
                    </a>
                </div>
            </form>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="w-full py-6 text-center text-xs text-gray-400 border-t border-gray-100 bg-white">
        © 2026 SIPESMA - Politeknik Negeri. Hak Cipta Dilindungi. • Pusat Data & Sistem Informasi Akademik
    </footer>
</body>
</html>