<x-admin-layout>
    <!-- 1. Header Status Alur Dokumen Persuratan -->
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-2">
            <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
            <h1 class="text-xl font-black text-gray-900">Status Alur Dokumen Persuratan</h1>
        </div>
        <span class="text-xs text-gray-400 font-medium">Klik kartu untuk beralih ke halaman terkait</span>
    </div>

    <!-- 2. Grid 5 Kartu Alur Dokumen (Gambar 2) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- 1. Surat Baru Masuk (Halaman A) -->
        <a href="{{ route('admin.verifikasi') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">SURAT BARU MASUK</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['masuk'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Berkas</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Dokumen baru diunggah mahasiswa</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Menuju Aktifitas</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 2. Diverifikasi (Halaman B) -->
        <a href="{{ route('admin.antrean') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">DIVERIFIKASI</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['diverifikasi'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Berkas</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Lolos verifikasi dokumen fisik/digital</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Menuju Aktifitas</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 3. Sedang Dikerjakan (Halaman C) -->
        <a href="{{ route('admin.pengerjaan') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">SEDANG DIKERJAKAN</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['dikerjakan'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Dokumen</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Penyusunan draf surat, penetapan...</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Menuju Aktifitas</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 4. Selesai Diterbitkan (Halaman D) -->
        <a href="{{ route('admin.selesai') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-[#5B4E96] hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">SELESAI DITERBITKAN</span>
                <div class="text-3xl font-black text-gray-900 mt-2 flex items-baseline">
                    {{ $stats['selesai'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Surat</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Surat sah berkode QR/TTE siap diunduh</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-[#5B4E96] group-hover:translate-x-1 transition-transform">
                <span>Menuju Aktifitas</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 5. Ditolak (Halaman E) -->
        <a href="{{ route('admin.ditolak') }}" class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs hover:border-red-300 hover:shadow-md transition flex flex-col justify-between group">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">DITOLAK</span>
                <div class="text-3xl font-black text-red-600 mt-2 flex items-baseline">
                    {{ $stats['ditolak'] }} <span class="text-xs font-semibold text-gray-400 ml-1.5">Berkas</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">Pengajuan tidak valid, salah format lampiran...</p>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center text-xs font-bold text-red-600 group-hover:translate-x-1 transition-transform">
                <span>Menuju Aktivitas</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>
    </div>

    <!-- 3. Tabel Permohonan Surat Terbaru & Follow Up Mahasiswa (Gambar 2) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-base font-black text-gray-900">Permohonan Surat Terbaru & Follow Up Mahasiswa</h2>
                <p class="text-xs text-gray-400 mt-0.5">Menampilkan maksimal 5 permohonan dengan prioritas tinggi dan tindak lanjut aktif dari mahasiswa.</p>
            </div>
            <a href="{{ route('admin.applications.index') }}" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] font-bold text-xs rounded-xl transition flex items-center space-x-1.5">
                <span>Selengkapnya</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">PRIORITAS / FOLLOW-UP</th>
                        <th class="px-6 py-4">KODE TIKET & WAKTU</th>
                        <th class="px-6 py-4">MAHASISWA & PROGRAM</th>
                        <th class="px-6 py-4">JENIS SURAT</th>
                        <th class="px-6 py-4">STATUS SAAT INI</th>
                        <th class="px-6 py-4 text-right">AKSI CEPAT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($priorityApplications as $app)
                        <tr class="hover:bg-purple-50/20 transition">
                                                        
                            <!-- Prioritas / Follow-Up Badge (Hilang setelah 24 jam tapi tetap di urutan atas) -->
                            <td class="px-6 py-4">
                                @php
                                    $isFollowUpActive = $app->last_follow_up_at && $app->last_follow_up_at->greaterThanOrEqualTo(now()->subHours(24));
                                @endphp
                                @if($isFollowUpActive)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-orange-50 text-orange-600 border border-orange-200 whitespace-nowrap">
                                        <svg class="w-3 h-3 mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                                        Follow-up Mahasiswa
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96] whitespace-nowrap">
                                        Surat Masuk
                                    </span>
                                @endif
                            </td>

                            <!-- Kode Tiket & Waktu -->
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold text-gray-900 block">#{{ $app->tracking_code }}</span>
                                <span class="text-[10px] text-gray-400 font-medium">{{ $app->created_at->format('d M Y, H:i') }} WIB</span>
                            </td>

                            <!-- Mahasiswa & Program -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $app->user->nama }}</div>
                                <div class="text-[10px] text-gray-400 font-medium">NIM {{ $app->user->nim }} • {{ $app->user->program_studi }}</div>
                            </td>

                            <!-- Jenis Surat -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800">{{ $app->letterType->name }}</div>
                            </td>

                            <!-- Status Saat Ini -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold
                                    {{ $app->status === 'dikirim' ? 'bg-purple-50 text-[#5B4E96]' : '' }}
                                    {{ $app->status === 'diverifikasi' ? 'bg-amber-50 text-amber-600' : '' }}
                                    {{ $app->status === 'dikerjakan' ? 'bg-blue-50 text-blue-600' : '' }}
                                    {{ $app->status === 'selesai' ? 'bg-emerald-50 text-emerald-600' : '' }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                        {{ $app->status === 'dikirim' ? 'bg-[#5B4E96]' : '' }}
                                        {{ $app->status === 'diverifikasi' ? 'bg-amber-500' : '' }}
                                        {{ $app->status === 'dikerjakan' ? 'bg-blue-500' : '' }}
                                        {{ $app->status === 'selesai' ? 'bg-emerald-500' : '' }}"></span>
                                    {{ $app->status === 'dikirim' ? 'Menunggu Verifikasi' : ($app->status === 'diverifikasi' ? 'Siap Dikerjakan' : ucfirst($app->status)) }}
                                </span>
                            </td>

                            <!-- Aksi Cepat -->
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.applications.show', $app) }}" class="px-3.5 py-1.5 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] font-bold rounded-xl text-xs transition inline-flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Tinjau</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                Tidak ada antrean permohonan surat prioritas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>