<x-admin-layout>
    <div class="mb-6">
        <div class="text-[11px] text-gray-400 font-bold mb-1">Dasbor Admin &rsaquo; Selesai Diterbitkan</div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-black text-gray-900">Selesai Diterbitkan</h1>
            <span class="px-3 py-0.5 rounded-full text-xs font-black bg-emerald-50 text-emerald-700">{{ $applications->total() }} Surat</span>
        </div>
        <p class="text-xs text-gray-400 mt-1">Daftar surat resmi yang telah sah diterbitkan, ditandatangani, dan siap diunduh.</p>
    </div>

    <!-- Filter Dropdown & Pencarian -->
    <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.selesai') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
            </div>

            <div class="md:col-span-5">
                <select name="letter_type" onchange="this.form.submit()" class="w-full py-2 bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    <option value="">Semua Kategori Surat</option>
                    @foreach($letterTypes as $lt)
                        <option value="{{ $lt->id }}" {{ request('letter_type') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition">Cari</button>
                @if(request('q') || request('letter_type'))
                    <a href="{{ route('admin.selesai') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition" title="Reset Filter">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Selesai Diterbitkan (Ramping, Bebas Scroll Bar) -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden" 
         x-data="{ previewModal: false, previewUrl: '' }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3.5 whitespace-nowrap">KODE TIKET</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">MAHASISWA & NIM</th>
                        <th class="px-4 py-3.5 w-52">JENIS SURAT</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">LAMA PENGERJAAN</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">TANGGAL TERBIT</th>
                        <th class="px-4 py-3.5 text-right whitespace-nowrap w-32">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $app)
                        @php
                            $durationDays = (int) floor($app->created_at->diffInDays($app->updated_at));
                            $durationHours = (int) $app->created_at->diffInHours($app->updated_at);
                        @endphp
                        <tr class="hover:bg-purple-50/20 transition">
                            <!-- 1. Kode Tiket -->
                            <td class="px-4 py-3 font-mono font-bold text-gray-900 whitespace-nowrap">
                                #{{ $app->tracking_code }}
                            </td>

                            <!-- 2. Mahasiswa & NIM (NIM & Prodi Terpisah 2 Baris) -->
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-gray-900 leading-tight">{{ $app->user->nama }}</div>
                                <div class="text-[11px] text-gray-500 font-mono mt-0.5 leading-tight">NIM {{ $app->user->nim }}</div>
                                <div class="text-[10px] text-gray-400 leading-tight">{{ $app->user->program_studi }}</div>
                            </td>

                            <!-- 3. Jenis Surat (Dibatasi Rapi Menjadi 2 Baris, Bebas Scroll Bar) -->
                            <td class="px-4 py-3 font-bold text-gray-800 max-w-[210px] leading-snug">
                                {{ $app->letterType->name }}
                            </td>
                            
                            <!-- 4. Lama Pengerjaan -->
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 text-[#5B4E96] whitespace-nowrap inline-flex items-center space-x-1.5">
                                    <span>⏱</span>
                                    <span>{{ $durationDays > 0 ? $durationDays . ' Hari' : ($durationHours > 0 ? $durationHours . ' Jam' : 'Kurang dari 1 Jam') }}</span>
                                </span>
                            </td>

                            <!-- 5. Tanggal Terbit (2 Baris: Tanggal di atas, Jam di bawah) -->
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap leading-tight">
                                <div class="font-medium text-gray-700">{{ $app->updated_at->format('d M Y,') }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $app->updated_at->format('H:i') }} WIB</div>
                            </td>

                            <!-- 6. Aksi: Tombol Atas Bawah -->
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex flex-col items-end space-y-1.5">
                                    <button @click="previewUrl = '{{ route('admin.applications.preview-letter', $app) }}'; previewModal = true" 
                                            class="w-28 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold rounded-xl text-[11px] transition border border-gray-200 text-center">
                                        Lihat Preview
                                    </button>
                                    <a href="{{ route('admin.applications.preview-letter', $app) }}" download="Surat_{{ $app->tracking_code }}.pdf" 
                                       class="w-28 py-1.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-[11px] transition shadow-xs flex items-center justify-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                Belum ada surat yang berstatus selesai diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>

        <!-- MODAL PREVIEW PDF SURAT RESMI -->
        <div x-show="previewModal" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-4xl w-full p-6 shadow-2xl flex flex-col h-[85vh]" @click.away="previewModal = false">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-3 flex-shrink-0">
                    <h3 class="text-base font-black text-gray-900">Preview Berkas Surat Resmi</h3>
                    <button @click="previewModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <div class="flex-1 bg-[#323639] rounded-2xl overflow-hidden relative">
                    <iframe :src="previewUrl" class="w-full h-full border-0 absolute inset-0"></iframe>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>