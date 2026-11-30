<x-admin-layout>
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('admin.applications.index') }}" class="text-xs text-[#5B4E96] font-bold hover:underline inline-flex items-center space-x-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Permohonan</span>
            </a>
            <h1 class="text-2xl font-black text-gray-900 mt-2">Detail Permohonan: #{{ $application->tracking_code }}</h1>
        </div>
        <div>
            <span class="px-3 py-1 rounded-full text-xs font-bold
                {{ $application->status === 'dikirim' ? 'bg-purple-100 text-[#5B4E96]' : '' }}
                {{ $application->status === 'diverifikasi' ? 'bg-amber-100 text-amber-700' : '' }}
                {{ $application->status === 'dikerjakan' ? 'bg-blue-100 text-blue-700' : '' }}
                {{ $application->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : '' }}
                {{ $application->status === 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                Status Saat Ini: {{ ucfirst($application->status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold flex items-center space-x-2">
            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 1. TAHAPAN PENGERJAAN SURAT (PROGRESS STEPPER) -->
    <div class="bg-white p-6 rounded-3xl shadow-xs border border-gray-100 mb-8">
        <h3 class="text-xs font-black uppercase text-gray-400 mb-6 tracking-wider">Tahapan Pengerjaan Surat:</h3>
        <div class="flex items-center justify-between relative max-w-2xl mx-auto px-4">
            <div class="absolute left-10 right-10 top-5 h-1 bg-gray-200 -translate-y-1/2 z-0"></div>
            @php
                $statusOrder = ['dikirim' => 1, 'diverifikasi' => 2, 'dikerjakan' => 3, 'selesai' => 4, 'ditolak' => 0];
                $currentStepNum = $statusOrder[$application->status] ?? 1;
                $steps = [
                    1 => ['key' => 'dikirim', 'label' => '1. Dikirim'],
                    2 => ['key' => 'diverifikasi', 'label' => '2. Diverifikasi'],
                    3 => ['key' => 'dikerjakan', 'label' => '3. Dikerjakan'],
                    4 => ['key' => 'selesai', 'label' => '4. Selesai'],
                ];
            @endphp
            @foreach($steps as $num => $step)
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-xs transition shadow-xs
                        {{ $currentStepNum >= $num ? 'bg-[#5B4E96] text-white ring-4 ring-purple-100' : 'bg-gray-100 text-gray-400' }}">
                        {{ $num }}
                    </div>
                    <span class="text-xs font-bold mt-2 whitespace-nowrap {{ $currentStepNum >= $num ? 'text-[#5B4E96]' : 'text-gray-400' }}">
                        {{ $step['label'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ previewModal: false, previewTitle: '', previewUrl: '', rejectModal: false }">
        
        <!-- KOLOM KIRI: DATA IDENTITAS, DATA FORMULIR, & LAMPIRAN BERKAS (2 SPAN) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- A. Data Identitas Mahasiswa (Bagian SIAKAD Dihapus Bersih) -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-gray-100">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                    <h3 class="text-sm font-black text-gray-900">Data Identitas Mahasiswa</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-gray-50/70 p-3 rounded-2xl border border-gray-100">
                        <span class="text-gray-400 text-[10px] font-bold uppercase tracking-wider block">Nama Lengkap</span>
                        <span class="font-bold text-gray-900 text-sm mt-0.5 block">{{ $application->user->nama }}</span>
                    </div>
                    <div class="bg-gray-50/70 p-3 rounded-2xl border border-gray-100">
                        <span class="text-gray-400 text-[10px] font-bold uppercase tracking-wider block">Nomor Induk Mahasiswa (NIM)</span>
                        <span class="font-mono font-bold text-gray-900 text-sm mt-0.5 block">{{ $application->user->nim }}</span>
                    </div>
                    <div class="bg-gray-50/70 p-3 rounded-2xl border border-gray-100">
                        <span class="text-gray-400 text-[10px] font-bold uppercase tracking-wider block">Jurusan & Program Studi</span>
                        <span class="font-bold text-gray-800 mt-0.5 block">{{ $application->user->jurusan }} - {{ $application->user->program_studi }} ({{ $application->user->jenjang }})</span>
                    </div>
                    <div class="bg-gray-50/70 p-3 rounded-2xl border border-gray-100">
                        <span class="text-gray-400 text-[10px] font-bold uppercase tracking-wider block">Email Pengiriman Surat</span>
                        <span class="font-bold text-[#5B4E96] mt-0.5 block">{{ $application->email_tujuan ?? $application->user->email_kampus }}</span>
                    </div>
                </div>
            </div>

            <!-- B. Data Formulir Surat (HANYA DATA YANG DIISI, TIDAK ADA KOLOM KOSONG) -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-gray-100">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                    <h3 class="text-sm font-black text-gray-900">Data Formulir Surat ({{ $application->letterType->name }})</h3>
                </div>

                @php
                    // Filter: Hanya tampilkan isian yang benar-benar ada nilainya (tidak null, tidak string kosong, tidak "-")
                    $validFormData = collect($application->form_data ?? [])->filter(function($val) {
                        if (is_null($val)) return false;
                        if (is_string($val) && (trim($val) === '' || trim($val) === '-' || trim($val) === 'null')) return false;
                        if (is_array($val) && empty($val)) return false;
                        return true;
                    });
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @forelse($validFormData as $key => $val)
                        <div class="bg-gray-50/70 p-3 rounded-2xl border border-gray-100">
                            <span class="text-gray-400 uppercase font-black text-[10px] tracking-wider block">
                                {{ str_replace('_', ' ', $key) }}
                            </span>
                            <span class="font-bold text-gray-900 mt-1 block">
                                {{ is_array($val) ? implode(', ', $val) : $val }}
                            </span>
                        </div>
                    @empty
                        <div class="col-span-2 text-gray-400 italic py-4 text-center">
                            Tidak ada data isian formulir tambahan.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- C. Lampiran Dokumen Mahasiswa (Preview & Unduh) -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-gray-100">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                    <h3 class="text-sm font-black text-gray-900">Lampiran Dokumen Mahasiswa</h3>
                </div>

                <div class="space-y-3">
                    @forelse($application->file_attachments ?? [] as $key => $path)
                        <div class="flex items-center justify-between p-3.5 bg-gray-50/80 rounded-2xl border border-gray-100 text-xs">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="font-bold text-gray-800 uppercase">{{ str_replace('_', ' ', $key) }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <!-- Tombol Preview Lampiran -->
                                <button type="button" 
                                        @click="previewTitle = '{{ strtoupper(str_replace('_', ' ', $key)) }}'; previewUrl = '{{ route('admin.applications.preview-attachment', [$application, $key]) }}'; previewModal = true"
                                        class="px-3 py-1.5 bg-white hover:bg-gray-100 text-gray-700 font-bold rounded-xl border border-gray-200 transition">
                                    Lihat Preview
                                </button>
                                <!-- Tombol Unduh Lampiran -->
                                <a href="{{ route('admin.applications.download', [$application, $key]) }}" 
                                   class="px-3 py-1.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl transition shadow-xs">
                                    Unduh Berkas
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-400 text-xs italic py-4 text-center">
                            Tidak ada berkas yang dilampirkan mahasiswa.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: STATUS PERMOHONAN BERTAHAP (TANPA DROPDOWN) -->
        <div>
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-gray-100 sticky top-6">
                <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-100">
                    <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                    <h3 class="text-sm font-black text-gray-900">Aksi Tahap Permohonan</h3>
                </div>

                {{-- TAHAP 1: STATUS DIKIRIM (VERIFIKASI ATAU TOLAK) --}}
                @if($application->status === 'dikirim')
                    <div class="space-y-4">
                        <div class="p-3.5 bg-purple-50 rounded-2xl border border-purple-100 text-xs text-[#5B4E96]">
                            <p class="font-bold">Tahap 1: Verifikasi Berkas</p>
                            <p class="text-[11px] text-gray-600 mt-1">Periksa kelengkapan form dan berkas mahasiswa. Klik <strong>Verifikasi</strong> untuk memindahkan ke antrean pengerjaan, atau <strong>Tolak</strong> jika data tidak sesuai.</p>
                        </div>

                        <!-- Tombol Verifikasi -->
                        <form action="{{ route('admin.applications.verify', $application) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-xs flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Verifikasi Berkas Surat</span>
                            </button>
                        </form>

                        <!-- Tombol Tolak -->
                        <button type="button" @click="rejectModal = true" class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition border border-red-200 flex items-center justify-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>Tolak Permohonan Surat</span>
                        </button>
                    </div>

                {{-- TAHAP 2: STATUS DIVERIFIKASI (SIAP DIKERJAKAN + EXCEL) --}}
                @elseif($application->status === 'diverifikasi')
                    <div class="space-y-4">
                        <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-800">
                            <p class="font-bold">Tahap 2: Antrean Pengerjaan</p>
                            <p class="text-[11px] text-gray-600 mt-1">Dokumen telah diverifikasi. Klik tombol di bawah untuk <strong>mengunduh isian form ke format Excel</strong> dan langsung memindahkan status ke mode <strong>Sedang Dikerjakan</strong>.</p>
                        </div>

                        <form action="{{ route('admin.applications.start-work', $application) }}" method="POST" id="form-start-work">
                            @csrf
                            <button type="button" 
                                    onclick="window.location.href='{{ route('admin.applications.export') }}?selected_ids={{ $application->id }}'; setTimeout(() => document.getElementById('form-start-work').submit(), 800);"
                                    class="w-full py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-xs flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Kerjakan & Unduh Data ke Excel</span>
                            </button>
                        </form>
                    </div>

                {{-- TAHAP 3: STATUS DIKERJAKAN (UNGGAH SURAT FINAL & SELESAIKAN) --}}
                @elseif($application->status === 'dikerjakan')
                    <div class="space-y-4">
                        <div class="p-3.5 bg-blue-50 rounded-2xl border border-blue-200 text-xs text-blue-800">
                            <p class="font-bold">Tahap 3: Sedang Dikerjakan</p>
                            <p class="text-[11px] text-gray-600 mt-1">Surat sedang dalam pembuatan. Jika surat resmi telah selesai ditandatangani, unggah file PDF final untuk menerbitkannya.</p>
                        </div>

                        <form action="{{ route('admin.applications.complete', $application) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-black uppercase text-gray-600 mb-1">Unggah Surat PDF Resmi (Final)</label>
                                <input type="file" name="completed_file" accept=".pdf" required class="w-full text-xs border border-purple-200 rounded-xl p-2 bg-purple-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#5B4E96] file:text-white hover:file:bg-[#4C3F82]">
                                <p class="text-[10px] text-gray-400 mt-1">*Maksimal 5MB. Otomatis diberi hash SHA-256.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-black uppercase text-gray-600 mb-1">Catatan / Keterangan (Opsional)</label>
                                <textarea name="catatan_admin" rows="2" placeholder="Catatan opsional untuk mahasiswa..." class="w-full border-gray-200 rounded-xl text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]"></textarea>
                            </div>

                            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-xs flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Terbitkan Surat (Selesai)</span>
                            </button>
                        </form>
                    </div>

                {{-- TAHAP 4: STATUS SELESAI --}}
                @elseif($application->status === 'selesai')
                    <div class="space-y-4">
                        <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-200 text-emerald-800 text-xs">
                            <div class="flex items-center space-x-1.5 font-black text-sm text-emerald-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Surat Resmi Telah Terbit</span>
                            </div>
                            <p class="text-[11px] text-gray-600 mt-1.5">Dokumen sah telah dikirimkan ke mahasiswa dan siap diunduh kapan saja.</p>
                        </div>

                        <!-- Tombol Preview & Unduh Surat Resmi -->
                        <div class="space-y-2">
                            <button type="button" 
                                    @click="previewTitle = 'Surat Resmi #{{ $application->tracking_code }}'; previewUrl = '{{ route('admin.applications.preview-letter', $application) }}'; previewModal = true"
                                    class="w-full py-2.5 bg-white hover:bg-gray-100 text-gray-800 font-bold rounded-xl text-xs transition border border-gray-200 flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat Preview Surat Resmi</span>
                            </button>

                            <a href="{{ route('admin.applications.preview-letter', $application) }}" download="Surat_{{ $application->tracking_code }}.pdf" 
                               class="w-full py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-xs flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh Surat PDF Resmi</span>
                            </a>
                        </div>
                    </div>

                {{-- STATUS DITOLAK --}}
                @elseif($application->status === 'ditolak')
                    <div class="p-4 bg-red-50 rounded-2xl border border-red-200 text-red-800 text-xs">
                        <div class="flex items-center space-x-1.5 font-black text-sm text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>Permohonan Ditolak</span>
                        </div>
                        <div class="mt-2 text-gray-700">
                            <span class="text-[10px] font-bold uppercase text-gray-400 block">Alasan Penolakan:</span>
                            <p class="mt-0.5 font-medium bg-white p-2.5 rounded-xl border border-red-100 text-red-700">{{ $application->catatan_admin ?? 'Berkas/form tidak memenuhi persyaratan.' }}</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        <!-- MODAL PREVIEW DOKUMEN / SURAT RESMI -->
        <div x-show="previewModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-4xl w-full h-[85vh] p-6 shadow-2xl flex flex-col" @click.away="previewModal = false">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-4 flex-shrink-0">
                    <div>
                        <h3 class="text-base font-black text-gray-900" x-text="previewTitle"></h3>
                        <p class="text-xs text-gray-400 mt-0.5">Pratinjau dokumen langsung di dalam sistem SIPESMA.</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a :href="previewUrl" target="_blank" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Tab Baru</span>
                        </a>
                        <button @click="previewModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold px-2">&times;</button>
                    </div>
                </div>
                <div class="flex-1 bg-gray-100 rounded-2xl overflow-hidden border border-gray-200">
                    <iframe :src="previewUrl" class="w-full h-full border-0"></iframe>
                </div>
            </div>
        </div>

        <!-- MODAL TOLAK PERMOHONAN -->
        <div x-show="rejectModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl" @click.away="rejectModal = false">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-gray-900">Tolak Permohonan Surat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Tuliskan alasan mengapa surat ini ditolak.</p>
                    </div>
                </div>

                <form action="{{ route('admin.applications.reject', $application) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-black uppercase text-gray-600 mb-1">Alasan Penolakan</label>
                        <textarea name="alasan" rows="3" required placeholder="Contoh: Lampiran transkrip nilai belum dilegalisir, mohon perbaiki pengajuan..." class="w-full border-gray-200 rounded-xl text-xs p-3 focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-2">
                        <button type="button" @click="rejectModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl text-xs transition shadow-xs">
                            Ya, Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-admin-layout>