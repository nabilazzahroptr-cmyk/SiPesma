<x-admin-layout>
    <!-- Header Halaman A -->
    <div class="mb-6">
        <div class="text-[11px] text-gray-400 font-bold mb-1">Dasbor Admin &rsaquo; Verifikasi Surat Baru Masuk</div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Verifikasi Surat</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-purple-50 text-[#5B4E96]">{{ $applications->total() }} Menunggu</span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Tinjau kelengkapan form pengajuan mahasiswa sebelum dialihkan ke antrean pengerjaan atau ditolak dengan alasan jelas.</p>
    </div>

    <!-- Filter Dropdown & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.verifikasi') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama mahasiswa atau NIM..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <div class="md:col-span-5">
                <select name="letter_type" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Kategori Surat ({{ $applications->total() }})</option>
                    @foreach($letterTypes as $lt)
                        <option value="{{ $lt->id }}" {{ request('letter_type') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition">Cari</button>
                @if(request('q') || request('letter_type'))
                    <a href="{{ route('admin.verifikasi') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition" title="Reset Filter">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Banner Info -->
    <div class="mb-4 p-3 bg-purple-50/70 border border-purple-100 rounded-2xl flex items-center justify-between text-xs font-bold text-[#5B4E96]">
        <div class="flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <span>{{ $applications->total() }} Surat Baru Menunggu Verifikasi Dokumen & Isian Form</span>
        </div>
        <span class="text-[11px] text-gray-400 font-semibold">Urutkan: Terbaru Masuk</span>
    </div>

    <!-- Tabel Verifikasi Surat -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden" 
         x-data="{ 
            verifyModal: false, 
            rejectModal: false, 
            detailModal: false,
            selectedApp: null,
            verifyUrl: '',
            rejectUrl: ''
         }">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 whitespace-nowrap">KODE TIKET & WAKTU</th>
                        <th class="px-6 py-4 whitespace-nowrap">MAHASISWA & NIM</th>
                        <th class="px-6 py-4 whitespace-nowrap">JENIS SURAT & KEPERLUAN</th>
                        <th class="px-6 py-4 whitespace-nowrap">KELENGKAPAN FORM & BERKAS</th>
                        <th class="px-6 py-4 text-right whitespace-nowrap">AKSI TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $app)
                        <tr class="hover:bg-purple-50/20 transition">
                            <!-- Kode Tiket & Waktu -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono font-bold text-gray-900 block">#{{ $app->tracking_code }}</span>
                                <span class="text-[10px] text-gray-400 font-medium">{{ $app->created_at->format('d M Y • H:i') }} WIB</span>
                                @if($app->last_follow_up_at && $app->last_follow_up_at->greaterThanOrEqualTo(now()->subHours(24)))
                                    <span class="mt-1 inline-block text-[9px] font-black text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full whitespace-nowrap">🔥 Prioritas Tinggi</span>
                                @else
                                    <span class="mt-1 inline-block text-[9px] font-bold text-gray-400 bg-gray-50 px-2 py-0.5 rounded-full">Standar</span>
                                @endif
                            </td>

                            <!-- Mahasiswa & NIM -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 text-[#5B4E96] font-black text-xs flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(substr($app->user->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 leading-tight">{{ $app->user->nama }}</div>
                                        <div class="text-[10px] text-gray-400 font-semibold leading-tight mt-0.5">NIM {{ $app->user->nim }}</div>
                                        <div class="text-[10px] text-indigo-600 font-medium leading-tight">{{ $app->user->program_studi }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Jenis Surat & Keperluan -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800">{{ $app->letterType->name }}</div>
                                <div class="text-[11px] text-gray-500 mt-0.5 line-clamp-1">
                                    {{ $app->form_data['tujuan_pembuatan'] ?? ($app->form_data['tujuan_pembuatan_surat'] ?? ($app->form_data['alasan_pengajuan'] ?? ($app->form_data['nama_kegiatan_atau_keperluan'] ?? 'Keperluan Akademik'))) }}
                                </div>
                            </td>

                            <!-- Kelengkapan Form & Berkas -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $filledCount = collect($app->form_data ?? [])->filter(fn($v) => !is_null($v) && trim((string)(is_array($v) ? implode('', $v) : $v)) !== '' && trim((string)$v) !== '-')->count();
                                    $fileCount = count($app->file_attachments ?? []);
                                @endphp
                                <div class="flex flex-wrap gap-1.5 mb-2">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-[#5B4E96]">
                                        ✓ {{ $filledCount }} Form Terisi
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">
                                        📎 {{ $fileCount }} Berkas
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    @foreach($app->file_attachments ?? [] as $key => $path)
                                        <a href="{{ route('admin.applications.preview-attachment', [$app, $key]) }}" target="_blank" class="inline-flex items-center text-[10px] font-bold text-gray-500 hover:text-[#5B4E96] mr-2">
                                            <svg class="w-3 h-3 mr-1 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Aksi Tindakan: Detail, Tolak, Verifikasi (Selalu Sejajar & Tidak Berlapis) -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-1.5 whitespace-nowrap">
                                    <!-- Tombol Detail Form -->
                                    <button @click="selectedApp = {{ json_encode($app) }}; detailModal = true" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold rounded-xl text-xs transition inline-flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Detail</span>
                                    </button>

                                    <!-- Tombol Tolak -->
                                    <button @click="rejectUrl = '{{ route('admin.applications.reject', $app) }}'; selectedApp = {{ json_encode($app) }}; rejectModal = true" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition inline-flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Tolak</span>
                                    </button>

                                    <!-- Tombol Verifikasi -->
                                    <button @click="verifyUrl = '{{ route('admin.applications.verify', $app) }}'; selectedApp = {{ json_encode($app) }}; verifyModal = true" class="px-3.5 py-1.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition inline-flex items-center space-x-1 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Verifikasi</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                Tidak ada permohonan surat baru yang perlu diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>

        <!-- POP UP MODAL KONFIRMASI VERIFIKASI -->
        <div x-show="verifyModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-md w-full p-6 text-center shadow-2xl" @click.away="verifyModal = false">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 text-[#5B4E96] mx-auto flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-base font-black text-gray-900 mb-1">Verifikasi Permohonan Surat?</h3>
                <p class="text-xs text-gray-500 mb-6 leading-relaxed">
                    Pastikan isian form dan berkas mahasiswa telah lengkap. Surat akan dialihkan ke status <strong>Antrean Pengerjaan (Halaman B)</strong>.
                </p>
                <div class="flex space-x-3">
                    <button type="button" @click="verifyModal = false" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <form :action="verifyUrl" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#5B4E96] text-white font-bold text-xs hover:bg-[#4C3F82] transition shadow-xs">
                            Ya, Verifikasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- POP UP MODAL TOLAK DENGAN ALASAN -->
        <div x-show="rejectModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl" @click.away="rejectModal = false">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-black text-gray-900">Alasan Penolakan Surat</h3>
                    <button @click="rejectModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <form :action="rejectUrl" method="POST">
                    @csrf
                    <p class="text-xs text-gray-500 mb-3 leading-relaxed">Tuliskan keterangan perbaikan atau alasan mengapa permohonan mahasiswa ini ditolak:</p>
                    <textarea name="alasan" rows="4" required placeholder="Contoh: Bukti slip pembayaran UKT buram/tidak terbaca..." class="w-full text-xs border border-gray-200 rounded-xl p-3 focus:ring-[#5B4E96] focus:border-[#5B4E96] mb-4"></textarea>
                    <div class="flex space-x-3">
                        <button type="button" @click="rejectModal = false" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shadow-xs">
                            Tolak Berkas
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- POP UP MODAL DETAIL ISIAN MAHASISWA (HANYA DATA TERISI & DILENGKAPI LAMPIRAN BERKAS) -->
        <div x-show="detailModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl max-h-[85vh] flex flex-col" @click.away="detailModal = false">
                <!-- Header Modal -->
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-4 flex-shrink-0">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Rincian Formulir Isian Mahasiswa</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Hanya menampilkan data yang diisi mahasiswa dan dokumen pendukung.</p>
                    </div>
                    <button @click="detailModal = false" class="p-1 text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <template x-if="selectedApp">
                    <div class="flex-1 overflow-y-auto space-y-4 pr-1 text-xs">
                        
                        <!-- Info Mahasiswa & Surat -->
                        <div class="p-4 bg-purple-50/60 rounded-2xl border border-purple-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                            <div>
                                <span class="text-gray-400 block text-[10px] font-bold uppercase tracking-wider">Pemohon</span>
                                <strong class="text-gray-900 text-sm block" x-text="selectedApp.user.nama"></strong>
                                <div class="text-gray-500 mt-0.5" x-text="'NIM: ' + selectedApp.user.nim + ' • ' + selectedApp.user.program_studi"></div>
                            </div>
                            <div class="sm:text-right">
                                <span class="text-gray-400 block text-[10px] font-bold uppercase tracking-wider">Jenis Surat</span>
                                <strong class="text-[#5B4E96] text-xs block" x-text="selectedApp.letter_type ? selectedApp.letter_type.name : 'Surat Permohonan'"></strong>
                                <span class="font-mono text-[10px] text-gray-400 mt-0.5 block" x-text="'#' + selectedApp.tracking_code"></span>
                            </div>
                        </div>

                        <!-- Grid Isian Form (Hanya Menampilkan Yang Diisi, Kotak Kosong Otomatis Hilang) -->
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-2">Data Isian Formulir:</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                                <template x-for="(val, key) in selectedApp.form_data" :key="key">
                                    <template x-if="val && String(val).trim() !== '' && String(val).trim() !== '-' && String(val).trim() !== 'null' && !['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'draft_id', 'attachments'].includes(key)">
                                        <div class="p-3 bg-gray-50/80 rounded-2xl border border-gray-100">
                                            <span class="text-gray-400 block text-[10px] font-bold uppercase tracking-wider" x-text="key.replaceAll('_', ' ')"></span>
                                            <span class="text-gray-900 font-bold mt-1 block text-xs" x-text="Array.isArray(val) ? val.join(', ') : val"></span>
                                        </div>
                                    </template>
                                </template>
                            </div>
                        </div>

                        <!-- Lampiran Berkas Mahasiswa (Preview & Unduh) -->
                        <div class="pt-4 border-t border-gray-100">
                            <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-2">Lampiran Berkas Mahasiswa:</span>
                            <div class="space-y-2">
                                <template x-for="(path, key) in selectedApp.file_attachments" :key="key">
                                    <div class="flex items-center justify-between p-3 bg-gray-50/80 rounded-2xl border border-gray-100 text-xs">
                                        <div class="flex items-center space-x-2">
                                            <svg class="w-4 h-4 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span class="font-bold text-gray-800" x-text="key.replaceAll('_', ' ').toUpperCase()"></span>
                                        </div>
                                        <div class="flex items-center space-x-1.5">
                                            <a :href="'/admin/applications/' + selectedApp.id + '/preview-attachment/' + key" target="_blank" class="px-3 py-1 bg-white hover:bg-gray-100 text-gray-700 font-bold rounded-xl border border-gray-200 text-[11px] transition">
                                                Lihat Preview
                                            </a>
                                            <a :href="'/admin/applications/' + selectedApp.id + '/download/' + key" class="px-3 py-1 bg-[#5B4E96] text-white font-bold rounded-xl text-[11px] transition shadow-xs">
                                                Unduh
                                            </a>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!selectedApp.file_attachments || Object.keys(selectedApp.file_attachments).length === 0">
                                    <div class="text-gray-400 italic text-xs py-2 text-center">Tidak ada dokumen yang dilampirkan mahasiswa.</div>
                                </template>
                            </div>
                        </div>

                    </div>
                </template>

                                <!-- Footer Modal: Aksi Cepat Langsung Dari Modal -->
                <template x-if="selectedApp">
                    <div class="pt-4 border-t border-gray-100 mt-4 flex items-center justify-between gap-2 flex-shrink-0">
                        <button type="button" @click="detailModal = false" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-bold text-xs transition">
                            Tutup
                        </button>
                        <div class="flex items-center space-x-2">
                            <button type="button"
                                    @click="rejectUrl = '/admin/applications/' + selectedApp.id + '/reject'; detailModal = false; rejectModal = true"
                                    class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition">
                                Tolak Berkas
                            </button>
                            <button type="button"
                                    @click="verifyUrl = '/admin/applications/' + selectedApp.id + '/verify'; detailModal = false; verifyModal = true"
                                    class="px-4 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-xs">
                                Verifikasi Surat
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>
</x-admin-layout>