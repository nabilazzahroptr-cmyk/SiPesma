<x-user-layout>
    <div class="max-w-4xl mx-auto">
        <!-- TOMBOL KEMBALI KE BERANDA -->
        <div class="mb-4">
            <a href="{{ route('user.home') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 hover:border-[#5B4E96] text-gray-700 hover:text-[#5B4E96] font-bold rounded-2xl text-xs shadow-xs transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-black text-gray-900">Lacak Status Surat</h1>
                <p class="text-xs text-gray-400 font-mono mt-0.5">
                    Kode Lacak: {{ $application->tracking_code }} • {{ $application->letterType->name ?? '-' }}
                </p>
            </div>
            <span class="px-3.5 py-1 rounded-full text-xs font-black uppercase
                {{ $application->status === 'dikirim' ? 'bg-blue-100 text-blue-700' : '' }}
                {{ $application->status === 'diverifikasi' ? 'bg-amber-100 text-amber-700' : '' }}
                {{ $application->status === 'dikerjakan' ? 'bg-indigo-100 text-indigo-700' : '' }}
                {{ $application->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : '' }}
                {{ $application->status === 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                {{ $application->status }}
            </span>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 text-emerald-700 rounded-2xl text-xs font-bold flex items-center space-x-2">
                <span>✓ {{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-300 text-red-700 rounded-2xl text-xs font-bold flex items-center space-x-2">
                <span>! {{ session('error') }}</span>
            </div>
        @endif

        <!-- KOTAK ALASAN PENOLAKAN (MUNCUL SAAT STATUS DITOLAK) -->
        @if($application->status === 'ditolak')
            <div class="bg-white p-7 rounded-3xl border border-red-100 shadow-sm mb-8">
                <div class="flex items-start space-x-4">
                    <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="flex-1">
                        <span class="text-[10px] font-black uppercase tracking-wider text-red-500">PERMOHONAN DITOLAK PETUGAS</span>
                        <h3 class="text-base font-black text-gray-900 mt-0.5">Keterangan Alasan Penolakan</h3>
                        <div class="mt-3 p-4 bg-red-50/70 border border-red-200 rounded-2xl text-xs font-semibold text-red-900 leading-relaxed">
                            {{ $application->catatan_admin ?: 'Berkas atau data pengajuan belum memenuhi persyaratan yang ditentukan petugas.' }}
                        </div>

                        @if($application->service)
                            <div class="mt-4">
                                <a href="{{ route('user.services.show', $application->service->slug) }}"
                                   class="inline-flex items-center space-x-2 px-5 py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs transition shadow-xs">
                                    <span>Ajukan Ulang Surat</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- PROGRESS STEPPER -->
        @php
            $statusOrder = ['dikirim' => 1, 'diverifikasi' => 2, 'dikerjakan' => 3, 'selesai' => 4, 'ditolak' => 0];
            $currentStepNum = $statusOrder[$application->status] ?? 1;
            $progressWidth = match ($currentStepNum) {
                0, 1 => '0%',
                2    => '33%',
                3    => '66%',
                4    => 'calc(100% - 3rem)',
                default => '0%',
            };
        @endphp
        <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-sm mb-8">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-6">TAHAPAN PENGERJAAN PERMOHONAN:</h3>

            <div class="max-w-2xl mx-auto relative my-2">
                <!-- Garis Track -->
                <div class="absolute left-6 right-6 top-5 h-1 bg-gray-100 -translate-y-1/2 z-0"></div>
                <div class="absolute left-6 top-5 h-1 {{ $application->status === 'ditolak' ? 'bg-red-500' : 'bg-[#5B4E96]' }} -translate-y-1/2 transition-all duration-500 z-0"
                     style="width: {{ $progressWidth }};"></div>

                <div class="flex justify-between items-start relative z-10">
                    <!-- 1. Dikirim -->
                    <div class="flex flex-col items-center text-center w-28">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-black {{ $application->status === 'ditolak' ? 'bg-red-600 text-white ring-4 ring-red-100' : 'bg-[#5B4E96] text-white ring-4 ring-purple-100' }} shadow-sm">
                            {{ $application->status === 'ditolak' ? '✕' : '1' }}
                        </div>
                        <span class="text-xs font-black {{ $application->status === 'ditolak' ? 'text-red-600' : 'text-[#5B4E96]' }} mt-2">
                            {{ $application->status === 'ditolak' ? 'Ditolak' : '1. Dikirim' }}
                        </span>
                    </div>

                    <!-- 2. Diverifikasi -->
                    <div class="flex flex-col items-center text-center w-28">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-black {{ $currentStepNum >= 2 ? 'bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                            2
                        </div>
                        <span class="text-xs font-black {{ $currentStepNum >= 2 ? 'text-[#5B4E96]' : 'text-gray-400' }} mt-2">2. Diverifikasi</span>
                    </div>

                    <!-- 3. Dikerjakan -->
                    <div class="flex flex-col items-center text-center w-28">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-black {{ $currentStepNum >= 3 ? 'bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                            3
                        </div>
                        <span class="text-xs font-black {{ $currentStepNum >= 3 ? 'text-[#5B4E96]' : 'text-gray-400' }} mt-2">3. Dikerjakan</span>
                    </div>

                    <!-- 4. Selesai -->
                    <div class="flex flex-col items-center text-center w-28">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-black {{ $currentStepNum >= 4 ? 'bg-emerald-600 text-white ring-4 ring-emerald-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                            4
                        </div>
                        <span class="text-xs font-black {{ $currentStepNum >= 4 ? 'text-emerald-600' : 'text-gray-400' }} mt-2">4. Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- BANTUAN & FOLLOW-UP PETUGAS (HANYA MUNCUL JIKA MASIH DIPROSES) -->
        @if(in_array($application->status, ['dikirim', 'diverifikasi', 'dikerjakan']))
            <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-sm mb-8">
                <h3 class="text-xs font-bold uppercase text-gray-500 mb-3">BANTUAN & FOLLOW-UP PETUGAS</h3>

                <div class="p-5 bg-amber-50 rounded-2xl border border-amber-200 text-xs">
                    <p class="text-amber-900 font-semibold leading-relaxed">
                        Permohonan ini telah diajukan selama <strong>{{ $daysPassed == 0 ? 'kurang dari 1' : $daysPassed }} hari</strong> dan belum selesai. Anda dapat mengirimkan pengingat ke petugas Tata Usaha.
                    </p>

                    <div class="mt-4">
                        @if($canFollowUp)
                            <form action="{{ route('user.applications.followup', $application) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-black rounded-xl text-xs transition shadow-sm">
                                    Kirim Follow-Up Pengingat ke Admin Divisi
                                </button>
                            </form>
                        @else
                            <button disabled class="px-5 py-2.5 bg-gray-200 text-gray-400 font-bold rounded-xl text-xs cursor-not-allowed">
                                Kirim Follow-Up Pengingat ke Admin Divisi
                            </button>
                            <p class="text-[11px] text-amber-700 mt-2 font-medium">
                                * Pengingat sudah dikirim. Anda dapat mengirimkan follow-up kembali setelah 2 hari (Sisa waktu: <strong>{{ $hoursLeft }} jam</strong>).
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @elseif($application->status === 'selesai')
            <div class="bg-white p-7 rounded-3xl border border-emerald-100 shadow-sm mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600">SURAT RESMI TERBIT</span>
                    <h3 class="text-base font-black text-gray-900 mt-0.5">E-Surat Anda Siap Diunduh</h3>
                    @if($application->catatan_admin)
                        <p class="text-xs text-gray-500 mt-1">Catatan petugas: {{ $application->catatan_admin }}</p>
                    @endif
                </div>
                <a href="{{ route('user.history.download', $application) }}"
                   class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-xs whitespace-nowrap">
                    Unduh Surat PDF
                </a>
            </div>
        @endif
    </div>
</x-user-layout>