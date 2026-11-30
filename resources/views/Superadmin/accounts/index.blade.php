<x-superadmin-layout>
    <!-- Header Halaman -->
    <div class="mb-6">
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Kelola Akun Pengguna</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-purple-50 text-[#5B4E96]">
                {{ $accounts->total() }} {{ $role === 'admin' ? 'Admin' : 'Mahasiswa' }}
            </span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Kelola kredensial login, status aktif akun, dan reset kata sandi mahasiswa maupun petugas admin divisi.</p>
    </div>

    <!-- Alert Password Baru Setelah Direset -->
    @if(session('password_reset'))
        <div class="mb-6 p-5 bg-amber-50 border border-amber-200 rounded-3xl shadow-xs">
            <div class="flex items-start space-x-3">
                <div class="w-9 h-9 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-black text-amber-900">Kata Sandi Berhasil Direset!</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Berikan kata sandi sementara berikut kepada pemilik akun terkait:</p>
                    <div class="mt-3 p-3.5 bg-white rounded-2xl border border-amber-200 text-xs font-mono space-y-1">
                        <div>Nama Akun: <strong class="text-gray-900">{{ session('password_reset')['nama'] }}</strong></div>
                        <div>Email Kampus: <strong class="text-gray-900">{{ session('password_reset')['email'] }}</strong></div>
                        <div>Sandi Baru: <strong class="text-red-600">{{ session('password_reset')['password'] }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Tab Pilihan Role -->
    <div class="flex items-center space-x-2 mb-4">
        <a href="{{ route('superadmin.accounts.index', ['role' => 'user']) }}"
           class="px-4 py-2.5 rounded-xl text-xs font-black transition flex items-center space-x-2 {{ $role === 'user' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-100' }}">
            <span>Mahasiswa</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $role === 'user' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }}">{{ $totalMahasiswaTab }}</span>
        </a>

        <a href="{{ route('superadmin.accounts.index', ['role' => 'admin']) }}"
           class="px-4 py-2.5 rounded-xl text-xs font-black transition flex items-center space-x-2 {{ $role === 'admin' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-100' }}">
            <span>Admin Divisi</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $role === 'admin' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }}">{{ $totalAdminTab }}</span>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
        <form method="GET" action="{{ route('superadmin.accounts.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <input type="hidden" name="role" value="{{ $role }}">

            <!-- Cari Nama / NIM / Email -->
            <div class="md:col-span-5 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="{{ $role === 'user' ? 'Cari nama, NIM, atau email mahasiswa...' : 'Cari nama atau email petugas admin...' }}"
                       class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <!-- Filter Prodi / Divisi -->
            <div class="md:col-span-3">
                @if($role === 'user')
                    <select name="prodi" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                        <option value="">Semua Program Studi</option>
                        @foreach($prodiList as $prodi)
                            <option value="{{ $prodi }}" {{ request('prodi') == $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                        @endforeach
                    </select>
                @else
                    <select name="service_id" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                        <option value="">Semua Divisi Layanan</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" {{ request('service_id') == $srv->id ? 'selected' : '' }}>{{ $srv->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <!-- Filter Status Akun -->
            <div class="md:col-span-2">
                <select name="status" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Akun Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Tombol Cari / Reset -->
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition shadow-xs">
                    Cari
                </button>
                @if(request()->filled('q') || request()->filled('prodi') || request()->filled('service_id') || request()->filled('status'))
                    <a href="{{ route('superadmin.accounts.index', ['role' => $role]) }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Akun -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-4 whitespace-nowrap">{{ $role === 'admin' ? 'PETUGAS ADMIN' : 'MAHASISWA & NIM' }}</th>
                        <th class="px-5 py-4 whitespace-nowrap">EMAIL KAMPUS</th>
                        <th class="px-5 py-4">{{ $role === 'admin' ? 'DIVISI LAYANAN' : 'PROGRAM STUDI & JURUSAN' }}</th>
                        <th class="px-5 py-4 whitespace-nowrap">STATUS AKUN</th>
                        <th class="px-5 py-4 text-right whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($accounts as $acc)
                        @php $isActive = $acc->is_active ?? true; @endphp
                        <tr class="{{ $isActive ? 'hover:bg-purple-50/20' : 'bg-red-50/20 opacity-80' }} transition">
                            <!-- 1. Nama & NIM -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-gray-900 leading-tight">{{ $acc->nama }}</div>
                                @if($acc->role === 'user')
                                    <div class="text-[11px] text-gray-500 font-mono mt-0.5 leading-tight">NIM {{ $acc->nim ?? '-' }}</div>
                                @else
                                    <div class="text-[10px] text-gray-400 mt-0.5 leading-tight">Petugas Tata Usaha</div>
                                @endif
                            </td>

                            <!-- 2. Email Kampus -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-mono font-semibold text-gray-700">{{ $acc->email_kampus }}</span>
                            </td>

                            <!-- 3. Divisi / Program Studi -->
                            <td class="px-5 py-3.5">
                                @if($acc->role === 'admin')
                                    <span class="px-3 py-1 bg-purple-50 text-[#5B4E96] border border-purple-100 rounded-full text-[10px] font-black whitespace-nowrap">
                                        {{ $acc->service->name ?? 'Semua Divisi' }}
                                    </span>
                                @else
                                    <div class="font-bold text-gray-800 leading-tight">{{ $acc->program_studi ?? '-' }}</div>
                                    <div class="text-[10px] text-gray-400 mt-0.5 leading-tight">{{ $acc->jurusan ?? '-' }} {{ $acc->jenjang ? '• ' . $acc->jenjang : '' }}</div>
                                @endif
                            </td>

                            <!-- 4. Status Akun & Biometrik -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    @if($isActive)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-red-100 text-red-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                                            Nonaktif
                                        </span>
                                    @endif

                                    @if($acc->role === 'user')
                                        <span class="text-[10px] {{ !empty($acc->face_descriptor) ? 'text-gray-500' : 'text-gray-400 italic' }}">
                                            {{ !empty($acc->face_descriptor) ? 'Wajah Terdaftar' : 'Belum Rekam Wajah' }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- 5. Aksi -->
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <!-- Reset Sandi -->
                                    <form action="{{ route('superadmin.accounts.reset-password', $acc) }}" method="POST" onsubmit="return confirm('Reset password akun ini?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                            Reset Sandi
                                        </button>
                                    </form>

                                    <!-- Nonaktifkan / Aktifkan Akun -->
                                    <form action="{{ route('superadmin.accounts.toggle-status', $acc) }}" method="POST"
                                          onsubmit="return confirm('{{ $isActive ? 'Nonaktifkan akun ini? Pengguna tidak akan bisa login sementara.' : 'Aktifkan kembali akun ini?' }}');">
                                        @csrf @method('PATCH')
                                        @if($isActive)
                                            <button type="submit" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Hapus Akun -->
                                    <form action="{{ route('superadmin.accounts.destroy', $acc) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 rounded-xl text-[11px] font-bold transition whitespace-nowrap">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                Tidak ada akun yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $accounts->links() }}
        </div>
    </div>
</x-superadmin-layout>