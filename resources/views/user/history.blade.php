<x-user-layout>
    @php
        // Ambil ID semua surat yang berstatus selesai di halaman ini untuk fitur Pilih Semua
        $completedOnPage = $applications->where('status', 'selesai')->pluck('id')->values()->all();
    @endphp

    <div x-data="{
        previewUrl: '',
        downloadUrl: '',
        previewTitle: '',
        previewModal: false,
        selectedIds: [],
        completedIds: {{ json_encode($completedOnPage) }},

        selectAll() {
            this.selectedIds = [...this.completedIds];
        },
        deselectAll() {
            this.selectedIds = [];
        },
        isAllSelected() {
            return this.completedIds.length > 0 && this.completedIds.every(id => this.selectedIds.includes(id));
        },
        toggleSelectAll() {
            if (this.isAllSelected()) {
                this.deselectAll();
            } else {
                this.selectAll();
            }
        },
        downloadZip() {
            if (this.selectedIds.length < 2) return;
            window.location.href = '{{ route('user.history.download-zip') }}?selected_ids=' + this.selectedIds.join(',');
        }
    }">

        <!-- 1. HEADER RIWAYAT + TOMBOL UNDUH ZIP SELEKSI (GAMBAR A) -->

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs font-bold flex items-center space-x-2 shadow-xs">
                    <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold flex items-center space-x-2 shadow-xs">
                    <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center space-x-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
                    <h1 class="text-xl font-black text-gray-900">Riwayat Pengajuan Surat</h1>
                </div>
                <p class="text-xs text-gray-400 mt-1">Pantau seluruh pengajuan, lihat catatan petugas, dan unduh berkas PDF resmi yang telah diterbitkan.</p>
            </div>

            <!-- Tombol Unduh ZIP (Aktif Hanya Jika Dipilih >= 2) -->
            <button type="button"
                    @click="downloadZip()"
                    :disabled="selectedIds.length < 2"
                    :class="selectedIds.length >= 2 
                        ? 'bg-[#5B4E96] hover:bg-[#4C3F82] text-white shadow-md cursor-pointer ring-2 ring-purple-200' 
                        : 'bg-gray-100 text-gray-400 border border-gray-200 cursor-not-allowed opacity-70'"
                    class="px-5 py-2.5 font-bold rounded-2xl text-xs flex items-center space-x-2 transition-all duration-200 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span x-show="selectedIds.length < 2">Unduh ZIP (Pilih min. 2)</span>
                <span x-show="selectedIds.length >= 2" x-cloak x-text="'Unduh ZIP (' + selectedIds.length + ' Surat Terpilih)'"></span>
            </button>
        </div>

        <!-- 2. FILTER PILLS (Semua, Diproses, Ditolak, Selesai) -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 sm:pb-0 w-full sm:w-auto">
                <a href="{{ route('user.history', ['tab' => 'semua']) }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ $statusFilter === 'semua' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Semua <span class="ml-1 opacity-80">{{ $countSemua }}</span>
                </a>
                <a href="{{ route('user.history', ['tab' => 'diproses']) }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ $statusFilter === 'diproses' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Diproses <span class="ml-1 opacity-80">{{ $countDiproses }}</span>
                </a>
                <a href="{{ route('user.history', ['tab' => 'ditolak']) }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ $statusFilter === 'ditolak' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Ditolak <span class="ml-1 opacity-80">{{ $countDitolak }}</span>
                </a>
                <a href="{{ route('user.history', ['tab' => 'selesai']) }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ $statusFilter === 'selesai' ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Selesai <span class="ml-1 opacity-80">{{ $countSelesai }}</span>
                </a>
            </div>

            <span class="text-xs text-gray-400 font-bold">
                Menampilkan {{ $applications->total() }} permohonan
            </span>
        </div>

        <!-- 3. SEARCH & DROPDOWN FILTER TOOLBAR -->
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <form method="GET" action="{{ route('user.history') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <input type="hidden" name="tab" value="{{ $statusFilter }}">

                <div class="md:col-span-5 relative">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama surat atau kode pelacakan (REQ-...)" class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                </div>

                <div class="md:col-span-4">
                    <select name="category" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                        <option value="">Semua Kategori</option>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ request('category') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <input type="month" name="month_year" value="{{ request('month_year') }}" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                </div>
            </form>
        </div>

        <!-- 4. TOOLBAR KETIKA SUDAH CENTANG CHECKBOX (PILIH SEMUA & BATALKAN) -->
<div x-show="selectedIds.length > 0" x-cloak x-transition class="mb-4 p-3.5 bg-purple-50/90 border border-purple-200 rounded-2xl flex flex-wrap items-center justify-between gap-3 shadow-xs">            <div class="flex items-center space-x-2.5">
                <span class="w-6 h-6 rounded-lg bg-[#5B4E96] text-white font-black text-xs flex items-center justify-center shadow-xs" x-text="selectedIds.length"></span>
                <span class="text-xs font-bold text-[#5B4E96]">Surat Selesai Dipilih</span>
                <span class="text-[11px] text-gray-400 font-medium" x-show="selectedIds.length < 2">(Pilih minimal 2 surat untuk mengaktifkan tombol Unduh ZIP)</span>
                <span class="text-[11px] text-emerald-600 font-bold" x-show="selectedIds.length >= 2">✓ Siap diunduh sebagai ZIP</span>
            </div>
            <div class="flex items-center space-x-2">
                <button type="button" @click="selectAll()" class="px-3.5 py-1.5 bg-white border border-purple-200 hover:border-[#5B4E96] text-[#5B4E96] font-bold rounded-xl text-xs transition shadow-2xs">
                    Pilih Semua
                </button>
                <button type="button" @click="deselectAll()" class="px-3.5 py-1.5 bg-white border border-gray-200 hover:border-red-300 text-red-600 font-bold rounded-xl text-xs transition shadow-2xs">
                    Batalkan Pilihan
                </button>
            </div>
        </div>

        <!-- 5. TABEL RIWAYAT DENGAN CHECKBOX -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <!-- Master Checkbox -->
                            <th class="px-4 py-4 w-12 text-center">
                                <input type="checkbox" 
                                       @change="toggleSelectAll()" 
                                       :checked="isAllSelected()"
                                       :disabled="completedIds.length === 0"
                                       class="w-4 h-4 text-[#5B4E96] rounded border-gray-300 focus:ring-[#5B4E96] cursor-pointer disabled:opacity-30">
                            </th>
                            <th class="px-4 py-4">KODE LACAK</th>
                            <th class="px-6 py-4">JENIS SURAT</th>
                            <th class="px-6 py-4">KATEGORI</th>
                            <th class="px-6 py-4">TANGGAL PENGAJUAN</th>
                            <th class="px-6 py-4">STATUS</th>
                            <th class="px-6 py-4 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($applications as $app)
                            <tr :class="selectedIds.includes({{ $app->id }}) ? 'bg-purple-50/40' : 'hover:bg-purple-50/20'" class="transition">
                                <!-- Checkbox per Baris (Hanya untuk Surat Selesai) -->
                                <td class="px-4 py-4 text-center">
                                    @if($app->status === 'selesai')
                                        <input type="checkbox" 
                                               value="{{ $app->id }}" 
                                               x-model.number="selectedIds"
                                               class="w-4 h-4 text-[#5B4E96] rounded border-gray-300 focus:ring-[#5B4E96] cursor-pointer">
                                    @else
                                        <span class="text-gray-300 text-xs font-bold">-</span>
                                    @endif
                                </td>

                                <!-- Kode Lacak -->
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-1 bg-purple-50 text-[#5B4E96] font-mono font-bold rounded-lg text-xs">
                                        {{ $app->tracking_code }}
                                    </span>
                                </td>

                                <!-- Jenis Surat -->
                                <td class="px-6 py-4 font-black text-gray-900">
                                    {{ $app->letterType->name }}
                                </td>

                                <!-- Kategori -->
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-[#5B4E96]">
                                        {{ $app->service->name }}
                                    </span>
                                </td>

                                <!-- Tanggal Pengajuan -->
                                <td class="px-6 py-4 text-gray-500 font-medium">
                                    {{ $app->created_at->format('d M Y') }}
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    @if($app->status === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Selesai
                                        </span>
                                    @elseif($app->status === 'ditolak')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-red-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span> Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                            {{ $app->status === 'diverifikasi' ? 'Verifikasi Berkas' : ($app->status === 'dikerjakan' ? 'Sedang Diproses' : 'Pengajuan Baru') }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        @if($app->status === 'selesai')
                                            <button @click="previewUrl = '{{ route('user.history.preview', $app) }}'; downloadUrl = '{{ route('user.history.download', $app) }}'; previewTitle = '{{ addslashes($app->letterType->name) }} ({{ $app->tracking_code }})'; previewModal = true"
                                                    class="px-3.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold rounded-xl text-xs transition">
                                                Lihat Detail
                                            </button>
                                            <a href="{{ route('user.history.download', $app) }}" class="px-3.5 py-1.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs flex items-center space-x-1.5 transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Unduh PDF</span>
                                            </a>
                                        @else
                                            <a href="{{ route('user.applications.tracking', $app->tracking_code) }}" class="px-4 py-1.5 border border-gray-200 hover:border-[#5B4E96] text-gray-600 hover:text-[#5B4E96] font-bold rounded-xl text-xs transition">
                                                Lihat Detail
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-gray-400">
                                    Tidak ada data permohonan surat yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $applications->links() }}
            </div>
        </div>

        <!-- 6. MODAL PREVIEW PDF RAPI & ELEGANT (GAMBAR B) -->
        <div x-show="previewModal" 
             class="fixed inset-0 z-50 overflow-y-auto bg-black/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div class="bg-white rounded-3xl max-w-5xl w-full shadow-2xl flex flex-col max-h-[92vh] overflow-hidden border border-gray-100" 
                 @click.away="previewModal = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <!-- Header Modal Rapi & Presisi -->
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white flex-shrink-0">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 flex items-center justify-center text-[#5B4E96] shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-gray-900 leading-tight">Preview Berkas Surat Resmi</h3>
                            <p class="text-xs text-gray-500 font-bold mt-0.5 tracking-tight" x-text="previewTitle"></p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <!-- Tombol Buka Tab Baru -->
                        <a :href="previewUrl" target="_blank" class="px-3.5 py-1.5 rounded-xl border border-gray-200 hover:border-[#5B4E96] text-gray-700 hover:text-[#5B4E96] font-bold text-xs flex items-center space-x-1.5 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Tab Baru</span>
                        </a>

                        <!-- Tombol Unduh PDF -->
                        <a :href="downloadUrl" class="px-3.5 py-1.5 rounded-xl bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs flex items-center space-x-1.5 transition shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh</span>
                        </a>

                        <!-- Tombol Close (Silang) Bulat -->
                        <button @click="previewModal = false" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Kontainer PDF Viewer -->
                <div class="p-4 bg-gray-50 flex-1 flex flex-col min-h-0">
                    <div class="w-full flex-1 h-[72vh] bg-[#323639] rounded-2xl overflow-hidden relative shadow-inner border border-gray-200">
                        <!-- iframe bersih langsung membaca previewUrl tanpa fragment hash -->
                        <iframe :src="previewUrl" class="w-full h-full border-0 absolute inset-0"></iframe>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-user-layout>