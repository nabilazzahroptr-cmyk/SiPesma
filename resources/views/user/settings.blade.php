<x-user-layout>
    <div class="max-w-4xl mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Pengaturan Akun</h1>
            <p class="text-xs text-gray-500">Kelola informasi kredensial, keamanan biometrik, dan riwayat aktivitas akun Anda.</p>
        </div>

        <!-- 1. INFORMASI AKUN (PERMANEN / READONLY) -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <h2 class="text-sm font-bold text-gray-800 mb-4 pb-2 border-b">1. Info Akun (Data Permanen Akademik)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div><label class="text-gray-400 block mb-1">NIM (Permanen)</label><input type="text" disabled value="{{ $user->nim }}" class="w-full bg-gray-100 text-gray-500 border-gray-200 rounded-lg text-xs"></div>
                <div><label class="text-gray-400 block mb-1">Nama Lengkap</label><input type="text" disabled value="{{ $user->nama }}" class="w-full bg-gray-100 text-gray-500 border-gray-200 rounded-lg text-xs"></div>
                <div><label class="text-gray-400 block mb-1">Jurusan</label><input type="text" disabled value="{{ $user->jurusan }}" class="w-full bg-gray-100 text-gray-500 border-gray-200 rounded-lg text-xs"></div>
                <div><label class="text-gray-400 block mb-1">Program Studi & Jenjang</label><input type="text" disabled value="{{ $user->program_studi }} ({{ $user->jenjang }})" class="w-full bg-gray-100 text-gray-500 border-gray-200 rounded-lg text-xs"></div>
            </div>
        </div>

        <!-- 2. UBAH PASSWORD -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <h2 class="text-sm font-bold text-gray-800 mb-4 pb-2 border-b">2. Ubah Password</h2>
            @if(session('success_password'))
                <div class="mb-4 p-3 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg">✓ {{ session('success_password') }}</div>
            @endif
            <form action="{{ route('user.settings.password') }}" method="POST" class="space-y-4 max-w-md">
                @csrf @method('PUT')
                <div><label class="text-xs font-bold text-gray-600 block mb-1">Password Saat Ini</label><input type="password" name="current_password" required class="w-full text-xs border-gray-300 rounded-lg"></div>
                <div><label class="text-xs font-bold text-gray-600 block mb-1">Password Baru</label><input type="password" name="password" required class="w-full text-xs border-gray-300 rounded-lg"></div>
                <div><label class="text-xs font-bold text-gray-600 block mb-1">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required class="w-full text-xs border-gray-300 rounded-lg"></div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold">Simpan Password Baru</button>
            </form>
        </div>

        <!-- 3. PENGATURAN BIOMETRIK & DURASI LOCKOUT -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <h2 class="text-sm font-bold text-gray-800 mb-4 pb-2 border-b">3. Pengaturan Biometrik Face Recognition</h2>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-xs font-bold text-gray-800">Rekam Ulang Biometrik Wajah</h3>
                    <p class="text-[11px] text-gray-500">Perbarui data vektor wajah Anda jika mengalami kesulitan verifikasi.</p>
                </div>
                <a href="{{ route('face.register.form') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-bold">
                    Rekam Ulang Wajah &rarr;
                </a>
            </div>

            <!-- Durasi Kunci Lockout Gagal 3x -->
            <form action="{{ route('user.settings.lockout') }}" method="POST" class="border-t pt-4">
                @csrf @method('PUT')
                <label class="text-xs font-bold text-gray-700 block mb-1">Durasi Kunci Sementara Akun (Jika Gagal Wajah 3 Kali)</label>
                <div class="flex items-center gap-3 max-w-xs">
                    <select name="lockout_duration_minutes" class="w-full text-xs border-gray-300 rounded-lg">
                        <option value="5" {{ $user->lockout_duration_minutes == 5 ? 'selected' : '' }}>5 Menit</option>
                        <option value="10" {{ $user->lockout_duration_minutes == 10 ? 'selected' : '' }}>10 Menit</option>
                        <option value="15" {{ $user->lockout_duration_minutes == 15 ? 'selected' : '' }}>15 Menit (Standar)</option>
                        <option value="30" {{ $user->lockout_duration_minutes == 30 ? 'selected' : '' }}>30 Menit</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        </div>

        <!-- 4. RIWAYAT AKTIVITAS LOGIN -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <h2 class="text-sm font-bold text-gray-800 mb-4 pb-2 border-b">4. Riwayat Aktivitas Login</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 uppercase text-gray-400 font-bold border-b">
                        <tr>
                            <th class="px-4 py-2">Metode Masuk</th>
                            <th class="px-4 py-2">Alamat IP</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($loginLogs as $log)
                            <tr>
                                <td class="px-4 py-2 font-bold uppercase">{{ str_replace('_', ' ', $log->login_method) }}</td>
                                <td class="px-4 py-2 font-mono">{{ $log->ip_address }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $log->status === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $log->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-right text-gray-400">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. HAPUS AKUN -->
        <div class="bg-white p-6 rounded-3xl border border-red-100 shadow-sm">
            <h2 class="text-sm font-bold text-red-600 mb-2">5. Hapus Akun Permanen</h2>
            <p class="text-xs text-gray-500 mb-4">Setelah akun dihapus, seluruh data riwayat permohonan surat akan dibersihkan dari sistem.</p>
            <form action="{{ route('user.settings.delete') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun Anda secara permanen? Tindakan ini tidak dapat dibatalkan.');">
                @csrf @method('DELETE')
                <div class="flex items-center gap-3 max-w-md">
                    <input type="password" name="confirm_password" required placeholder="Ketik password untuk konfirmasi" class="w-full text-xs border-red-200 rounded-lg">
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold flex-shrink-0">Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</x-user-layout>