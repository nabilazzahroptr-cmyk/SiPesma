<x-superadmin-layout>
    <!-- 1. Header Ringkasan Sistem -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-6">
        <div class="flex items-center space-x-2">
            <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
            <h1 class="text-xl font-black text-gray-900">Ringkasan Sistem Pelayanan Kampus</h1>
        </div>
        <span class="text-xs text-gray-400 font-medium">Klik kartu untuk beralih ke halaman manajemen terkait</span>
    </div>

    <!-- 2. Grid 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('superadmin.accounts.index', ['role' => 'user']) }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">TOTAL MAHASISWA</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['total_mahasiswa'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Akun</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Mahasiswa terdaftar pengguna layanan persuratan</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Kelola Akun Mahasiswa</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <a href="{{ route('superadmin.accounts.index', ['role' => 'admin']) }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">TOTAL ADMIN DIVISI</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['total_admin'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Petugas</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Staf tata usaha pengelola verifikasi & penerbitan</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Kelola Admin Divisi</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <a href="{{ route('superadmin.services.index') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">DIVISI LAYANAN</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['total_layanan'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Divisi</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Mencakup total {{ $stats['total_jenis_surat'] ?? 0 }} kategori sub-jenis surat aktif</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Kelola Unit Layanan</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">PERMOHONAN SURAT</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['total_surat'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Berkas</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Akumulasi permohonan masuk seluruh divisi</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs">
                <span class="text-gray-400 font-medium">Selesai diterbitkan</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600">{{ $stats['surat_selesai'] ?? 0 }} Surat</span>
            </div>
        </div>
    </div>

    <!-- 3. PENGATURAN BANNER PENGUMUMAN BERANDA MAHASISWA (GAMBAR 3) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs p-6 mb-6"
         x-data="{
            bannerText: @js($announcementText),
            isActive: {{ $announcementActive ? 'true' : 'false' }}
         }">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
            <div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                    <h2 class="text-base font-black text-gray-900">Pengumuman Periode pada Beranda Mahasiswa</h2>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">Ubah teks informasi periode pengajuan surat yang tampil pada banner beranda akun mahasiswa.</p>
            </div>

            <!-- Switcher Tampilkan / Sembunyikan -->
            <div class="flex items-center space-x-2.5">
                <span class="text-xs font-bold" :class="isActive ? 'text-[#5B4E96]' : 'text-gray-400'" x-text="isActive ? 'Ditampilkan ke Mahasiswa' : 'Disembunyikan'"></span>
                <button type="button" @click="isActive = !isActive"
                        :class="isActive ? 'bg-[#5B4E96]' : 'bg-gray-200'"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out">
                    <span :class="isActive ? 'translate-x-5' : 'translate-x-0'"
                          class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                </button>
            </div>
        </div>

        <!-- Pratinjau Tampilan di Halaman User -->
        <div class="mb-4 p-4 rounded-2xl bg-gradient-to-r from-[#5B4E96] to-[#786BAE] text-white">
            <span class="text-[10px] uppercase tracking-wider text-purple-200 font-bold block mb-2">Pratinjau di Beranda Mahasiswa:</span>
            <div x-show="isActive" x-cloak class="inline-flex items-center bg-white/15 backdrop-blur-md px-3.5 py-1.5 rounded-full text-xs font-bold">
                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                <span x-text="bannerText || 'Teks pengumuman kosong...'"></span>
            </div>
            <div x-show="!isActive" x-cloak class="text-xs text-purple-200 italic">
                (Label pengumuman sedang disembunyikan dari beranda mahasiswa)
            </div>
        </div>

        <form action="{{ route('superadmin.announcement.update') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="hidden" name="announcement_active" :value="isActive ? 1 : 0">
            <input type="text" name="announcement_text" x-model="bannerText" required maxlength="255"
                   placeholder="Contoh: Periode Pengajuan Surat Semester Genap 2024/2025 Aktif hingga 15 Maret 2025"
                   class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-semibold focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            <button type="submit" class="px-5 py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition shadow-xs whitespace-nowrap">
                Simpan Pengumuman
            </button>
        </form>
    </div>

    <!-- 4. Tabel Ringkasan Divisi Layanan & Kinerja Surat -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-base font-black text-gray-900">Ringkasan Unit Divisi & Beban Layanan</h2>
                <p class="text-xs text-gray-400 mt-0.5">Daftar divisi layanan aktif beserta admin penanggung jawab dan statistik dokumen.</p>
            </div>
            <a href="{{ route('superadmin.services.index') }}" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] font-bold text-xs rounded-xl transition flex items-center space-x-1.5 whitespace-nowrap">
                <span>Kelola Layanan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">DIVISI LAYANAN</th>
                        <th class="px-6 py-4">ADMIN PENANGGUNG JAWAB</th>
                        <th class="px-6 py-4 whitespace-nowrap">JENIS SURAT</th>
                        <th class="px-6 py-4 whitespace-nowrap">SEDANG DIPROSES</th>
                        <th class="px-6 py-4 whitespace-nowrap">SELESAI TERBIT</th>
                        <th class="px-6 py-4 text-right whitespace-nowrap">AKSI CEPAT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($services as $srv)
                        @php $primaryAdmin = $srv->admins->first(); @endphp
                        <tr class="hover:bg-purple-50/20 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $srv->name }}</div>
                                <div class="text-[10px] text-gray-400 mt-0.5 max-w-xs truncate">{{ $srv->description ?? 'Unit pelayanan administrasi akademik mahasiswa' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($primaryAdmin)
                                    <div class="font-bold text-gray-800">{{ $primaryAdmin->nama }}</div>
                                    <div class="text-[11px] font-mono text-gray-400">{{ $primaryAdmin->email_kampus }}</div>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-red-50 text-red-600">Belum Ada Admin</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96]">
                                    {{ $srv->letter_types_count }} Kategori
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    {{ $srv->diproses_count }} Berkas
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                    {{ $srv->selesai_count }} Surat
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('superadmin.services.index') }}" class="px-3.5 py-1.5 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] font-bold rounded-xl text-xs transition inline-flex items-center space-x-1">
                                    <span>Atur</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">Belum ada divisi layanan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-superadmin-layout>