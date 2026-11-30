<x-admin-layout>
    <div class="mb-6">
        <div class="text-[11px] text-gray-400 font-bold mb-1">Dasbor Admin &rsaquo; Surat Ditolak</div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Surat Ditolak</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-red-50 text-red-600">{{ $applications->total() }} Berkas</span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Daftar permohonan surat yang tidak memenuhi syarat beserta alasan penolakan dari petugas.</p>
    </div>

        <!-- Filter Dropdown & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.ditolak') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <div class="md:col-span-5">
                <select name="letter_type" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Kategori Surat Ditolak</option>
                    @foreach($letterTypes as $lt)
                        <option value="{{ $lt->id }}" {{ request('letter_type') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition">Cari</button>
                @if(request('q') || request('letter_type'))
                    <a href="{{ route('admin.ditolak') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition" title="Reset Filter">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Ditolak -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden" 
         x-data="{ detailModal: false, selectedApp: null }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">KODE TIKET</th>
                        <th class="px-6 py-4">MAHASISWA & NIM</th>
                        <th class="px-6 py-4">JENIS SURAT</th>
                        <th class="px-6 py-4">ALASAN PENOLAKAN</th>
                        <th class="px-6 py-4">TANGGAL DITOLAK</th>
                        <th class="px-6 py-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $app)
                        <tr class="hover:bg-red-50/20 transition">
                            <td class="px-6 py-4 font-mono font-bold text-gray-900">#{{ $app->tracking_code }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $app->user->nama }}</div>
                                <div class="text-[10px] text-gray-400">NIM {{ $app->user->nim }} • {{ $app->user->program_studi }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">{{ $app->letterType->name }}</td>
                            <td class="px-6 py-4">
                                <div class="p-2.5 bg-red-50 text-red-700 rounded-xl text-xs font-semibold leading-relaxed max-w-sm">
                                    {{ $app->catatan_admin ?? 'Berkas persyaratan tidak memenuhi syarat.' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $app->updated_at->format('d M Y, H:i') }} WIB</td>
                            <td class="px-6 py-4 text-right">
                                <button @click="selectedApp = {{ json_encode($app) }}; detailModal = true" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold rounded-xl text-xs transition">
                                    Detail Data Form
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                Tidak ada arsip surat yang ditolak.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>

        <!-- MODAL DETAIL DATA FORM & ALASAN -->
        <div x-show="detailModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl max-h-[85vh] overflow-y-auto" @click.away="detailModal = false">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-black text-gray-900">Data Permohonan yang Ditolak</h3>
                    <button @click="detailModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <template x-if="selectedApp">
                    <div class="space-y-4 text-xs">
                        <div class="p-4 bg-red-50 rounded-2xl border border-red-200">
                            <span class="text-red-500 block text-[10px] font-bold uppercase">Alasan Penolakan Petugas:</span>
                            <p class="text-red-800 font-bold mt-1" x-text="selectedApp.catatan_admin"></p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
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
        </div>

    </div>
</x-admin-layout>