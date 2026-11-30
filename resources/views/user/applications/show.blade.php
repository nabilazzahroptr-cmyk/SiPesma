<x-user-layout>
    <div class="max-w-4xl mx-auto">
        <!-- TOMBOL KEMBALI KE BERANDA (BENTUK BUTTON) -->
        <div class="mb-4">
            <a href="{{ route('user.home') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 hover:border-[#5B4E96] text-gray-700 hover:text-[#5B4E96] font-bold rounded-2xl text-xs shadow-xs transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-black text-gray-900">Lacak Status Surat</h1>
                <p class="text-xs text-gray-400 font-mono mt-0.5">Kode Lacak: {{ $application->tracking_code }}</p>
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

        <!-- PROGRESS STEPPER RAPI & PRESISI -->
        @php
            $statusOrder = ['dikirim' => 1, 'diverifikasi' => 2, 'dikerjakan' => 3, 'selesai' => 4, 'ditolak' => 0];
            $currentStepNum = $statusOrder[$application->status] ?? 1;
        @endphp
        <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-sm mb-8">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-6">TAHAPAN PENGERJAAN PERMOHONAN:</h3>
            
            <div class="max-w-2xl mx-auto relative my-2">
                <!-- Garis Track di Titik Tengah Lingkaran (top: 20px) -->
                <div class="absolute left-6 right-6 top-5 h-1 bg-gray-100 -translate-y-1/2 z-0"></div>
                <div class="absolute left-6 top-5 h-1 bg-[#5B4E96] -translate-y-1/2 transition-all duration-500 z-0"
                     style="width: {{ $currentStepNum == 1 ? '0%' : ($currentStepNum == 2 ? '33%' : ($currentStepNum == 3 ? '66%' : 'calc(100% - 3rem)')) }};"></div>

                <div class="flex justify-between items-start relative z-10">
                    <!-- 1. Dikirim -->
                    <div class="flex flex-col items-center text-center w-28">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-black bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm">
                            1
                        </div>
                        <span class="text-xs font-black text-[#5B4E96] mt-2">1. Dikirim</span>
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

        <!-- BANTUAN & FOLLOW-UP PETUGAS (DENGAN COOLDOWN 2 HARI & HARI BILANGAN BULAT) -->
        <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-sm mb-8">
            <h3 class="text-xs font-bold uppercase text-gray-500 mb-3">BANTUAN & FOLLOW-UP PETUGAS</h3>
            
            <div class="p-5 bg-amber-50 rounded-2xl border border-amber-200 text-xs">
                <!-- Format Bilangan Bulat -->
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
    </div>
</x-user-layout>