<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESMA - Registrasi Akun Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf9fd] font-sans antialiased text-gray-800 flex flex-col min-h-screen">

    <!-- HEADER RESMI -->
    <header class="w-full bg-white border-b border-gray-100 py-3.5 px-6 sm:px-12 flex justify-between items-center shadow-xs">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-sm shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-base font-black text-[#5d4ebb] tracking-wide">SIPESMA</span>
        </div>
        <div class="flex items-center space-x-6 text-xs font-bold text-gray-600">
            <a href="{{ route('login') }}" class="hover:text-[#5d4ebb] transition">Masuk</a>
            <a href="{{ route('register') }}" class="text-[#5d4ebb]">Registrasi</a>
            <div class="w-7 h-7 rounded-full bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        </div>
    </header>

    <!-- POP-UP MODAL KESALAHAN JIKA PENDAFTARAN GAGAL -->
    @if ($errors->any())
    <div id="error-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-red-100 text-center animate-bounce-short">
            <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg font-black text-gray-900">Pendaftaran Belum Berhasil!</h3>
            <p class="text-xs text-gray-500 mt-1 mb-4">Mohon perbaiki data berikut agar akun dapat didaftarkan:</p>
            
            <div class="bg-red-50 text-red-700 text-xs rounded-2xl p-4 text-left space-y-1 mb-6 border border-red-100">
                @foreach ($errors->all() as $error)
                    <div class="flex items-start">
                        <span class="mr-2">•</span>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>

            <button onclick="document.getElementById('error-modal').remove()" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold text-xs transition">
                Perbaiki Data Sekarang
            </button>
        </div>
    </div>
    @endif

    <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 my-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <h1 class="text-2xl font-black text-gray-900 leading-tight">Registrasi Akun Mahasiswa</h1>
            
            <!-- PERINGATAN DATA PERMANEN -->
            <div class="mt-3 p-4 bg-amber-50/70 border-l-4 border-amber-500 rounded-r-2xl">
                <h4 class="text-xs font-black text-amber-900 uppercase tracking-wide">PERHATIAN PENTING: Data Permanen!</h4>
                <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                    Pastikan <strong>NIM, Jurusan, dan Program Studi</strong> diisi dengan benar. Data ini akan menjadi data permanen akademik dan <strong>tidak dapat diubah mandiri</strong> setelah registrasi.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
                @csrf

                <!-- Baris 1: Nama & NIM -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap (Sesuai KTM) <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama Lengkap Anda" 
                               class="w-full px-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor Induk Mahasiswa (NIM) <span class="text-red-500">*</span></label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 2105172001" 
                               class="w-full px-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition">
                    </div>
                </div>

                <!-- Baris 2: Email Kampus -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Kampus Resmi (@students.polmed.ac.id) <span class="text-red-500">*</span></label>
                    <input type="email" name="email_kampus" value="{{ old('email_kampus') }}" required placeholder="nama_mahasiswa@students.polmed.ac.id" 
                           class="w-full px-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition">
                </div>

                <!-- Baris 3: Jenjang, Jurusan & Program Studi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenjang <span class="text-red-500">*</span></label>
                        <select name="jenjang" required class="w-full py-3 px-3.5 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb]">
                            <option value="D3">D3 (Diploma 3)</option>
                            <option value="D4">D4 (Diploma 4 / Sarjana Terapan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Jurusan <span class="text-red-500">*</span></label>
                        <select name="jurusan" id="jurusan" required class="w-full py-3 px-3.5 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb]" onchange="updateProdi()">
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Teknik Mesin">Teknik Mesin</option>
                            <option value="Teknik Sipil">Teknik Sipil</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Teknik Komputer dan Informatika">Teknik Komputer dan Informatika</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Administrasi Niaga">Administrasi Niaga</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Program Studi <span class="text-red-500">*</span></label>
                        <select name="program_studi" id="program_studi" required class="w-full py-3 px-3.5 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb]">
                            <option value="">-- Pilih Jurusan Dulu --</option>
                        </select>
                    </div>
                </div>

                <!-- Baris 4: Kata Sandi Baru & Konfirmasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi Baru <span class="text-red-500">*</span></label>
                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter" oninput="validatePasswordStrength()"
                               class="w-full px-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb] transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi" oninput="validatePasswordStrength()"
                               class="w-full px-4 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:ring-2 focus:ring-[#5d4ebb] transition">
                    </div>
                </div>

                <!-- INDIKATOR SYARAT PASSWORD (AKTIF / HIJAU DINAMIS) -->
                <div class="space-y-2">
                    <div class="flex flex-wrap gap-2 text-[10px] font-bold">
                        <span id="pill-len" class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full border border-gray-200 transition">
                            ✕ Minimal 8 karakter
                        </span>
                        <span id="pill-case" class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full border border-gray-200 transition">
                            ✕ Huruf besar & kecil
                        </span>
                        <span id="pill-num-sym" class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full border border-gray-200 transition">
                            ✕ Kombinasi angka & simbol
                        </span>
                        <span id="pill-match" class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full border border-gray-200 transition">
                            ✕ Konfirmasi sandi cocok
                        </span>
                    </div>
                </div>

                <!-- Checkbox Persetujuan Biometrik -->
                <div class="p-4 bg-purple-50/40 rounded-2xl border border-purple-100 flex items-start space-x-3">
                    <input type="checkbox" required id="agree" onchange="validatePasswordStrength()" class="mt-0.5 rounded border-purple-300 text-[#5d4ebb] focus:ring-[#5d4ebb]">
                    <label for="agree" class="text-xs text-gray-600 leading-relaxed cursor-pointer">
                        Saya menyetujui <strong>Ketentuan Layanan, Kebijakan Privasi</strong>, dan bersedia melakukan enrollment biometrik <strong>Face Recognition</strong> untuk perlindungan data pribadi dan keabsahan pengurusan surat digital.
                    </label>
                </div>

                <!-- Tombol Submit (HANYA AKTIF JIKA SEMUA SYARAT PASSWORD MEMENUHI) -->
                <div>
                    <button type="submit" id="btn-register" disabled 
                            class="w-full py-4 bg-[#5d4ebb] hover:bg-[#4d3ea3] text-white rounded-2xl font-black text-xs tracking-wide shadow-xl shadow-purple-500/20 disabled:opacity-30 disabled:cursor-not-allowed transition flex items-center justify-center space-x-2">
                        <span>Daftar & Lanjut ke Enrollment Wajah</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

                <div class="text-center text-xs text-gray-500 pt-2">
                    Sudah memiliki akun terdaftar? <a href="{{ route('login') }}" class="font-bold text-[#5d4ebb] hover:underline">Masuk ke Akun Anda &rarr;</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="w-full py-6 text-center text-xs text-gray-400 border-t border-gray-100 bg-white">
        © 2026 SIPESMA - Politeknik Negeri. Hak Cipta Dilindungi. • Pusat Data & Sistem Informasi Akademik
    </footer>

    <!-- SCRIPT VALIDASI PASSWORD KETAT & DROPDOWN PRODI -->
    <script>
        const prodiData = {
            "Teknik Mesin": ["Teknik Mesin", "Teknik Konversi Energi", "Teknologi Rekayasa Pengelasan dan Fabrikasi", "Teknologi Rekayasa Energi Terbarukan", "Teknologi Rekayasa Kimia Industri", "Teknologi Rekayasa Manufaktur"],
            "Teknik Sipil": ["Teknik Sipil", "Teknik Perancangan Jalan dan Jembatan", "Manajemen Rekayasa Konstruksi Gedung"],
            "Teknik Elektro": ["Teknik Listrik", "Teknik Elektronika", "Teknik Telekomunikasi", "Teknologi Rekayasa Jaringan Telekomunikasi", "Teknologi Rekayasa Instalasi Listrik", "Teknologi Rekayasa Otomasi"],
            "Teknik Komputer dan Informatika": ["Teknik Komputer", "Manajemen Informatika", "Teknologi Rekayasa Perangkat Lunak", "Teknologi Rekayasa Multimedia Grafis"],
            "Akuntansi": ["Akuntansi", "Keuangan dan Perbankan", "Keuangan dan Perbankan Syariah", "Akuntansi Keuangan Publik", "Sistem Informasi Akuntansi"],
            "Administrasi Niaga": ["Administrasi Bisnis", "Manajemen Bisnis", "Usaha Jasa Konvensi, Perjalanan Insentif dan Pameran", "Bahasa Inggris"]
        };

        function updateProdi() {
            const j = document.getElementById('jurusan').value;
            const p = document.getElementById('program_studi');
            p.innerHTML = '<option value="">-- Pilih Program Studi --</option>';
            if (j && prodiData[j]) {
                prodiData[j].forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item;
                    opt.textContent = item;
                    p.appendChild(opt);
                });
            }
        }

        // VALIDASI KETAT PASSWORD SECARA REALTIME
        function validatePasswordStrength() {
            const p1 = document.getElementById('password').value;
            const p2 = document.getElementById('password_confirmation').value;
            const agree = document.getElementById('agree').checked;
            const btn = document.getElementById('btn-register');

            // 1. Cek Minimal 8 Karakter
            const isLenValid = p1.length >= 8;
            updatePill('pill-len', isLenValid, 'Minimal 8 karakter');

            // 2. Cek Huruf Besar & Huruf Kecil
            const isCaseValid = /[A-Z]/.test(p1) && /[a-z]/.test(p1);
            updatePill('pill-case', isCaseValid, 'Huruf besar & kecil');

            // 3. Cek Angka & Simbol
            const isNumSymValid = /[0-9]/.test(p1) && /[^A-Za-z0-9]/.test(p1);
            updatePill('pill-num-sym', isNumSymValid, 'Kombinasi angka & simbol');

            // 4. Cek Konfirmasi Password Cocok
            const isMatchValid = p1.length > 0 && p1 === p2;
            updatePill('pill-match', isMatchValid, 'Konfirmasi sandi cocok');

            // JIKA SEMUA KRITERIA TERPENUHI, AKTIFKAN TOMBOL DAFTAR
            if (isLenValid && isCaseValid && isNumSymValid && isMatchValid && agree) {
                btn.disabled = false;
            } else {
                btn.disabled = true;
            }
        }

        function updatePill(id, isValid, label) {
            const el = document.getElementById(id);
            if (isValid) {
                el.className = "px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200 transition font-bold";
                el.innerText = `✓ ${label}`;
            } else {
                el.className = "px-3 py-1 bg-gray-100 text-gray-400 rounded-full border border-gray-200 transition font-bold";
                el.innerText = `✕ ${label}`;
            }
        }
    </script>
</body>
</html>