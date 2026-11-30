<x-admin-layout>
    <div class="mb-6">
        <div class="text-[11px] text-gray-400 font-bold mb-1">Dasbor Admin &rsaquo; Antrean Pengerjaan Surat</div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Antrean Pengerjaan Surat</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-amber-50 text-amber-700">{{ $applications->total() }} Surat</span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Daftar permohonan yang telah lolos verifikasi dan siap dikerjakan oleh petugas.</p>
    </div>

        <!-- Toolbar Filter Dropdown & Search -->
    <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.antrean') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <div class="md:col-span-5">
                <select name="letter_type" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Kategori Antrean ({{ $applications->total() }})</option>
                    @foreach($letterTypes as $lt)
                        <option value="{{ $lt->id }}" {{ request('letter_type') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition">Cari</button>
                @if(request('q') || request('letter_type'))
                    <a href="{{ route('admin.antrean') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition" title="Reset Filter">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Antrean Pengerjaan -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden" 
         x-data="{ 
            workModal: false, 
            selectedApp: null, 
            startWorkUrl: '' 
         }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">KODE TIKET</th>
                        <th class="px-6 py-4">MAHASISWA & NIM</th>
                        <th class="px-6 py-4">JENIS SURAT</th>
                        <th class="px-6 py-4">TANGGAL VERIFIKASI</th>
                        <th class="px-6 py-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $app)
                        <tr class="hover:bg-purple-50/20 transition">
                            <td class="px-6 py-4 font-mono font-bold text-gray-900">#{{ $app->tracking_code }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $app->user->nama }}</div>
                                <div class="text-[10px] text-gray-400">NIM {{ $app->user->nim }} • {{ $app->user->program_studi }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">{{ $app->letterType->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $app->updated_at->format('d M Y, H:i') }} WIB</td>
                            <td class="px-6 py-4 text-right">
                                <button @click="selectedApp = {{ json_encode($app) }}; startWorkUrl = '{{ route('admin.applications.start-work', $app) }}'; workModal = true" 
                                        class="px-4 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition inline-flex items-center space-x-1.5 shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Detail & Kerjakan</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                Tidak ada antrean pengerjaan surat saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>

        <!-- MODAL DETAIL FORM & MULAI KERJAKAN -->
        <div x-show="workModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-3xl w-full p-6 shadow-2xl max-h-[90vh] flex flex-col" @click.away="workModal = false">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-4 flex-shrink-0">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Rincian Data Pengerjaan Surat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Tinjau seluruh data form mahasiswa sebelum memulai penyusunan surat resmi.</p>
                    </div>
                    <button @click="workModal = false" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="flex-1 overflow-y-auto space-y-4 pr-1 text-xs">
                    <template x-if="selectedApp">
                        <div>
                            <div class="p-4 bg-purple-50 rounded-2xl mb-4 flex justify-between items-center">
                                <div>
                                    <div class="text-[10px] uppercase font-bold text-[#5B4E96]">MAHASISWA PEMOHON</div>
                                    <strong class="text-sm text-gray-900" x-text="selectedApp.user.nama"></strong>
                                    <div class="text-gray-500 mt-0.5" x-text="'NIM: ' + selectedApp.user.nim + ' • ' + selectedApp.user.program_studi"></div>
                                </div>
                                <span class="px-3 py-1 bg-white font-mono font-bold rounded-xl text-xs text-[#5B4E96]" x-text="'#' + selectedApp.tracking_code"></span>
                            </div>

                            <div class="text-xs font-black text-gray-800 mb-2">ISIAN FORMULIR:</div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                                <template x-for="(val, key) in selectedApp.form_data" :key="key">
                                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="text-gray-400 block text-[10px] font-bold uppercase" x-text="key.replaceAll('_', ' ')"></span>
                                        <span class="text-gray-900 font-bold mt-1 block" x-text="val"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-between items-center mt-4 flex-shrink-0">
                    <button type="button" @click="workModal = false" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                        Tutup
                    </button>
                    <form :action="startWorkUrl" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-sm flex items-center space-x-2">
                            <span>Mulai Kerjakan (Pindah ke Halaman C) &rarr;</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>