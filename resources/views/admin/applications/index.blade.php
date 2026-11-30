<x-admin-layout>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Seluruh Permohonan Surat</h1>
            <p class="text-xs text-gray-400 mt-1">Daftar lengkap permohonan surat mahasiswa pada divisi Anda.</p>
        </div>
    </div>

    <div x-data="{
        selectedIds: [],
        exportSelectedExcel() {
            let url = '{{ route('admin.applications.export') }}';
            if (this.selectedIds.length > 0) {
                url += '?selected_ids=' + this.selectedIds.join(',');
            }
            window.location.href = url;
        }
    }">

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
            <form method="GET" action="{{ route('admin.applications.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Cari Nama/NIM -->
                <div class="md:col-span-4 relative">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, atau kode tiket..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                </div>

                <!-- Filter Kategori Surat -->
                <div class="md:col-span-3">
                    <select name="letter_type" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700">
                        <option value="">Semua Kategori Surat</option>
                        @foreach($letterTypes as $lt)
                            <option value="{{ $lt->id }}" {{ request('letter_type') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div class="md:col-span-2">
                    <select name="status" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700">
                        <option value="">Semua Status</option>
                        <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Surat Baru</option>
                        <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                        <option value="dikerjakan" {{ request('status') == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Tombol Ekspor Excel -->
                <div class="md:col-span-3 flex justify-end">
                    <button type="button" @click="exportSelectedExcel()" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition flex items-center justify-center space-x-1.5 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span x-text="selectedIds.length > 0 ? 'Ekspor ' + selectedIds.length + ' Dipilih' : 'Ekspor Semua ke Excel'"></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Seluruh Permohonan -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-4 w-10 text-center">#</th>
                            <th class="px-6 py-4">KODE TIKET</th>
                            <th class="px-6 py-4">MAHASISWA & NIM</th>
                            <th class="px-6 py-4">JENIS SURAT</th>
                            <th class="px-6 py-4">STATUS</th>
                            <th class="px-6 py-4">TANGGAL MASUK</th>
                            <th class="px-6 py-4 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($applications as $app)
                            <tr :class="selectedIds.includes({{ $app->id }}) ? 'bg-purple-50/40' : ({{ $app->last_follow_up_at ? 'true' : 'false' }} ? 'bg-orange-50/30' : 'hover:bg-purple-50/20')" class="transition">
                                <td class="px-4 py-4 text-center">
                                    <input type="checkbox" value="{{ $app->id }}" x-model.number="selectedIds" class="w-4 h-4 text-[#5B4E96] rounded border-gray-300 focus:ring-[#5B4E96] cursor-pointer">
                                </td>
                                <td class="px-6 py-4">
<span class="font-mono font-bold text-gray-900 block">#{{ $app->tracking_code }}</span>
    @if($app->last_follow_up_at && $app->last_follow_up_at->greaterThanOrEqualTo(now()->subHours(24)))
        <span class="inline-block mt-0.5 text-[9px] font-black text-orange-600 bg-orange-100 px-2.5 py-0.5 rounded-full whitespace-nowrap">Follow-Up Aktif</span>
    @endif
</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $app->user->nama }}</div>
                                    <div class="text-[10px] text-gray-400">NIM {{ $app->user->nim }} • {{ $app->user->program_studi }}</div>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $app->letterType->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                        {{ $app->status === 'dikirim' ? 'bg-purple-50 text-[#5B4E96]' : '' }}
                                        {{ $app->status === 'diverifikasi' ? 'bg-amber-50 text-amber-600' : '' }}
                                        {{ $app->status === 'dikerjakan' ? 'bg-blue-50 text-blue-600' : '' }}
                                        {{ $app->status === 'selesai' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                        {{ $app->status === 'ditolak' ? 'bg-red-50 text-red-600' : '' }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $app->created_at->format('d M Y, H:i') }} WIB</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.applications.show', $app) }}" class="px-3.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold rounded-xl text-xs transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-gray-400">
                                    Tidak ada data permohonan surat.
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

    </div>
</x-admin-layout>