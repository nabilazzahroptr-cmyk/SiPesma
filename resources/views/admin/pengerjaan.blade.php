<x-admin-layout>
    <div class="mb-6">
        <div class="text-[11px] text-gray-400 font-bold mb-1">Dasbor Admin &rsaquo; Sedang Dikerjakan</div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Sedang Dikerjakan</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-blue-50 text-blue-700">{{ $applications->total() }} Dokumen</span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Centang baris untuk mengekspor isian formulir mahasiswa ke format Excel, atau terbitkan surat resmi jika sudah selesai.</p>
    </div>

    <div x-data="{
        selectedIds: [],
        completeModal: false,
        completeUrl: '',
        selectedApp: null,

        exportSelectedExcel() {
            if (this.selectedIds.length === 0) return;
            window.location.href = '{{ route('admin.applications.export') }}?selected_ids=' + this.selectedIds.join(',');
        }
    }">

        <!-- Toolbar Filter Kategori, Pencarian, & Ekspor Excel (Gambar A) -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 md:pb-0 w-full md:w-auto">
                <a href="{{ route('admin.pengerjaan') }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ !request('letter_type') ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Semua Kategori
                </a>
                @foreach($letterTypes as $lt)
                    <a href="{{ route('admin.pengerjaan', ['letter_type' => $lt->id, 'q' => request('q')]) }}" class="px-4 py-2 rounded-xl text-xs font-black transition {{ request('letter_type') == $lt->id ? 'bg-[#5B4E96] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        {{ $lt->name }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
                <!-- Form Pencarian (Nama / NIM) -->
                <form method="GET" action="{{ route('admin.pengerjaan') }}" class="w-full md:w-64">
                    <input type="hidden" name="letter_type" value="{{ request('letter_type') }}">
                    <div class="relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    </div>
                </form>

                <!-- Tombol Unduh Data Mahasiswa Terpilih ke Excel -->
                <button type="button" 
                        @click="exportSelectedExcel()"
                        :disabled="selectedIds.length === 0"
                        :class="selectedIds.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm cursor-pointer' : 'bg-gray-100 text-gray-400 cursor-not-allowed border border-gray-200'"
                        class="px-4 py-2 rounded-xl font-bold text-xs flex items-center space-x-1.5 transition flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span x-text="selectedIds.length > 0 ? 'Unduh Form ke Excel (' + selectedIds.length + ')' : 'Centang untuk Unduh Excel'"></span>
                </button>
            </div>
        </div>

        <!-- Tabel Sedang Dikerjakan -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-4 w-10 text-center">#</th>
                            <th class="px-6 py-4">KODE TIKET</th>
                            <th class="px-6 py-4">MAHASISWA & NIM</th>
                            <th class="px-6 py-4">JENIS SURAT</th>
                            <th class="px-6 py-4">ISIAN FORMULIR</th>
                            <th class="px-6 py-4 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($applications as $app)
                            <tr :class="selectedIds.includes({{ $app->id }}) ? 'bg-purple-50/40' : 'hover:bg-purple-50/20'" class="transition">
                                <td class="px-4 py-4 text-center">
                                    <input type="checkbox" value="{{ $app->id }}" x-model.number="selectedIds" class="w-4 h-4 text-[#5B4E96] rounded border-gray-300 focus:ring-[#5B4E96] cursor-pointer">
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-gray-900">#{{ $app->tracking_code }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $app->user->nama }}</div>
                                    <div class="text-[10px] text-gray-400">NIM {{ $app->user->nim }} • {{ $app->user->program_studi }}</div>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $app->letterType->name }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-[11px] text-gray-600 line-clamp-2">
                                        @foreach($app->form_data as $k => $v)
                                            <span class="font-semibold">{{ str_replace('_', ' ', $k) }}:</span> {{ is_array($v) ? implode(', ', $v) : $v }} •
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button @click="selectedApp = {{ json_encode($app) }}; completeUrl = '{{ route('admin.applications.complete', $app) }}'; completeModal = true" 
                                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition inline-flex items-center space-x-1 shadow-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Terbitkan Surat (Selesai)</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-400">
                                    Tidak ada surat yang sedang dalam mode pengerjaan.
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

        <!-- MODAL UNGGAH SURAT RESMI SELESAI -->
        <div x-show="completeModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl" @click.away="completeModal = false">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-black text-gray-900">Terbitkan Surat Resmi (PDF)</h3>
                    <button @click="completeModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <form :action="completeUrl" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Unggah Dokumen Surat Resmi (PDF) <span class="text-red-500">*</span></label>
                        <input type="file" name="completed_file" accept=".pdf" required class="w-full text-xs border border-gray-200 rounded-xl p-2.5 bg-gray-50">
                        <p class="text-[10px] text-gray-400 mt-1">*Surat akan otomatis dihitung SHA-256 dan dikirim ke mahasiswa.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan_admin" rows="2" placeholder="Catatan untuk mahasiswa..." class="w-full text-xs border border-gray-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div class="flex space-x-3">
                        <button type="button" @click="completeModal = false" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition shadow-xs">
                            Selesaikan & Terbitkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-admin-layout>