<x-user-layout>
    <!-- 1. HEADER DRAF PENGAJUAN SURAT (GAMBAR 4) -->
    <div class="mb-6">
        <div class="flex items-center space-x-2">
            <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
            <h1 class="text-xl font-black text-gray-900">Draf Pengajuan Surat</h1>
        </div>
        <p class="text-xs text-gray-400 mt-1">Kelola formulir pengajuan surat yang tersimpan sementara. Lanjutkan pengisian kapan saja sebelum dikirimkan ke pihak akademik kampus.</p>
    </div>

    <!-- 2. SEARCH & FILTER TOOLBAR -->
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
        <form method="GET" action="{{ route('user.drafts.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <!-- Cari Judul Surat / No Draf -->
            <div class="md:col-span-6 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul surat atau nomor referensi draf..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <!-- Filter Kategori -->
            <div class="md:col-span-3">
                <select name="category" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Kategori</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" {{ request('category') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sort & Refresh -->
            <div class="md:col-span-3 flex items-center space-x-2">
                <select class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700">
                    <option>Terakhir Diedit (Terbaru)</option>
                </select>
                <a href="{{ route('user.drafts.index') }}" class="p-2 bg-gray-50 hover:bg-gray-100 rounded-xl text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- 3. TABEL LIST DRAF (GAMBAR 4) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">NOMOR DRAF</th>
                        <th class="px-6 py-4">JENIS SURAT</th>
                        <th class="px-6 py-4">KATEGORI</th>
                        <th class="px-6 py-4">TERAKHIR DISIMPAN</th>
                        <th class="px-6 py-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($drafts as $draft)
                        <tr class="hover:bg-purple-50/20 transition">
                            <!-- Nomor Draf -->
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-purple-50 text-[#5B4E96] font-mono font-bold rounded-lg text-xs">
                                    {{ $draft->tracking_code }}
                                </span>
                            </td>

                            <!-- Jenis Surat -->
                            <td class="px-6 py-4 font-black text-gray-900">
                                {{ $draft->letterType->name }}
                            </td>

                            <!-- Kategori -->
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-[#5B4E96]">
                                    {{ $draft->service->name }}
                                </span>
                            </td>

                            <!-- Terakhir Disimpan -->
                            <td class="px-6 py-4 text-gray-500 font-medium">
                                {{ $draft->updated_at->diffForHumans() }}
                                <span class="text-[10px] text-gray-400 block">{{ $draft->updated_at->format('H:i') }} WIB</span>
                            </td>

                            <!-- Aksi (Lanjutkan & Hapus) -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- Tombol Lanjutkan (Mengarahkan ke Gambar 5) -->
                                    <a href="{{ route('user.services.show', ['slug' => $draft->service->slug, 'draft' => $draft->id]) }}" class="px-4 py-1.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs flex items-center space-x-1.5 transition shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        <span>Lanjutkan</span>
                                    </a>

                                    <!-- Tombol Hapus Draf -->
                                    <form action="{{ route('user.drafts.destroy', $draft->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus draf ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 rounded-lg hover:bg-red-50 transition" title="Hapus Draf">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                Tidak ada draf formulir yang tersimpan sementara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 flex justify-between items-center">
            <span class="text-xs text-gray-400">Menampilkan {{ $drafts->count() }} dari {{ $drafts->total() }} draf surat aktif</span>
            {{ $drafts->links() }}
        </div>
    </div>
</x-user-layout>