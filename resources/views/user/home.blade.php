<x-user-layout>
    <!-- POP-UP NOTIFIKASI BERHASIL FOLLOW-UP / ERROR -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed bottom-6 right-6 z-50 bg-[#5B4E96] text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 text-xs font-bold transition">
            <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center font-bold">✓</div>
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="text-white/60 hover:text-white ml-2 text-sm">✕</button>
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed bottom-6 right-6 z-50 bg-red-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 text-xs font-bold transition">
            <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center font-bold">!</div>
            <span>{{ session('error') }}</span>
            <button @click="show = false" class="text-white/60 hover:text-white ml-2 text-sm">✕</button>
        </div>
    @endif

        <!-- 1. BANNER SELAMAT DATANG -->
    @php
        $bannerText = \App\Models\SystemSetting::getValue(
            'announcement_text',
            'Periode Pengajuan Surat Semester Genap 2024/2025 Aktif hingga 15 Maret 2025'
        );
        $bannerActive = \App\Models\SystemSetting::getValue('announcement_active', '1') === '1';
        $firstServiceSlug = \App\Models\Service::orderBy('id')->value('slug') ?? 'akademik';
    @endphp
    <div class="relative bg-gradient-to-r from-[#5B4E96] to-[#786BAE] rounded-3xl p-8 sm:p-10 text-white shadow-lg mb-10 overflow-hidden">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative z-10">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black leading-tight">
                    Selamat Datang Kembali, {{ auth()->user()->nama }}!
                </h1>
                <p class="text-purple-100 text-xs sm:text-sm mt-1.5 font-medium">
                    {{ auth()->user()->program_studi }} • Jurusan {{ auth()->user()->jurusan }} |
                </p>

                @if($bannerActive && !empty($bannerText))
                    <div class="mt-4 inline-flex items-center bg-white/15 backdrop-blur-md px-3.5 py-1.5 rounded-full text-xs font-semibold">
                        <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span>{{ $bannerText }}</span>
                    </div>
                @endif
            </div>

            <a href="{{ route('user.services.show', $firstServiceSlug) }}" class="px-6 py-3 bg-white text-[#5B4E96] font-black rounded-2xl shadow-md hover:bg-purple-50 transition text-xs flex items-center space-x-2 flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan Surat Baru</span>
            </a>
        </div>
    </div>

    <!-- 2. ALUR PENGAJUAN -->
    <div class="mb-10">
        <div class="flex justify-between items-center mb-4">
            <div>
                <div class="flex items-center space-x-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
                    <h2 class="text-sm font-black text-gray-900">Alur Pengajuan E-Surat SIPAM</h2>
                </div>
                <p class="text-[11px] text-gray-400 mt-0.5">Standar Operasional Prosedur Pelayanan Akademik Bebas Kertas</p>
            </div>
            <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">SOP 2024</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-black text-[#5B4E96] bg-purple-50 px-2 py-1 rounded-lg">01</span>
                </div>
                <h3 class="text-xs font-black text-gray-800">Pilih Layanan</h3>
                <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">Buka katalog surat akademik sesuai keperluan resmi instansi/perusahaan.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-black text-[#5B4E96] bg-purple-50 px-2 py-1 rounded-lg">02</span>
                </div>
                <h3 class="text-xs font-black text-gray-800">Isi Form & Berkas</h3>
                <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">Lengkapi data terverifikasi dan unggah dokumen persyaratan (PDF/JPG).</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-black text-[#5B4E96] bg-purple-50 px-2 py-1 rounded-lg">03</span>
                </div>
                <h3 class="text-xs font-black text-gray-800">Pantau Tracking</h3>
                <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">Notifikasi realtime via portal dan email dari verifikator TU secara berkala.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-black text-[#5B4E96] bg-purple-50 px-2 py-1 rounded-lg">04</span>
                </div>
                <h3 class="text-xs font-black text-gray-800">Unduh E-Surat</h3>
                <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">Surat terbit dengan Tanda Tangan Elektronik resmi Balai Sertifikasi (BSrE).</p>
            </div>
        </div>
    </div>

    <!-- 3. PERMOHONAN BERJALAN -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <div>
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <h2 class="text-sm font-black text-gray-900">Permohonan Berjalan</h2>
                </div>
                <p class="text-[11px] text-gray-400 mt-0.5">Pantau status berkas Anda secara transparan dan terintegrasi</p>
            </div>
            <span class="px-3 py-1 bg-purple-50 text-[#5B4E96] rounded-full text-xs font-black">
                {{ $runningApplications->count() }} Aktif
            </span>
        </div>

        <div class="space-y-4">
            @forelse($runningApplications as $app)
                @php
                    $canFollowUpCard = (!$app->last_follow_up_at || $app->last_follow_up_at->addDays(2)->isPast());
                    $hoursWait = 0;
                    if (!$canFollowUpCard && $app->last_follow_up_at) {
                        $hoursWait = \Carbon\Carbon::now()->diffInHours($app->last_follow_up_at->addDays(2));
                    }
                @endphp
                <div class="bg-white rounded-3xl border border-gray-100 p-6 sm:p-7 shadow-sm">
                    <!-- Header Card & 2 Tombol -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-start space-x-3.5">
                            <div class="w-10 h-10 rounded-2xl bg-purple-50 text-[#5B4E96] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h3 class="text-sm font-black text-gray-900">{{ $app->letterType->name }}</h3>
                                    <span class="px-2 py-0.5 bg-purple-50 text-[#5B4E96] rounded-md text-[10px] font-mono font-bold">
                                        #{{ $app->tracking_code }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1">
                                    Keperluan: {{ $app->form_data['keperluan'] ?? ($app->form_data['tujuan_pembuatan'] ?? $app->service->name) }} • Diajukan {{ $app->created_at->format('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        <!-- 2 BUTTON: FOLLOW UP (2 HARI SEKALI) & DETAIL -->
                        <div class="flex items-center space-x-2 w-full sm:w-auto">
                            @if($canFollowUpCard)
                                <form action="{{ route('user.applications.followup', $app->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-purple-50 text-[#5B4E96] hover:bg-purple-100 font-bold rounded-xl text-xs flex items-center space-x-1.5 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <span>Follow Up &gt;</span>
                                    </button>
                                </form>
                            @else
                                <button disabled class="px-4 py-2 bg-gray-100 text-gray-400 font-bold rounded-xl text-xs flex items-center space-x-1.5 cursor-not-allowed" title="Dapat di-follow up lagi setelah 2 hari">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Terkirim ({{ $hoursWait }}j)</span>
                                </button>
                            @endif

                            <a href="{{ route('user.applications.tracking', $app->tracking_code) }}" class="px-5 py-2 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold rounded-xl text-xs flex items-center space-x-1 transition shadow-sm">
                                <span>Detail &gt;</span>
                            </a>
                        </div>
                    </div>

                    <!-- PROGRESS BAR SEJAJAR RAPI (PRESISI DI TENGAH LINGKARAN) -->
                    @php
                        $step = 1;
                        if ($app->status === 'diverifikasi') $step = 2;
                        if ($app->status === 'dikerjakan') $step = 3;
                        if ($app->status === 'selesai') $step = 4;
                    @endphp
                    <div class="pt-6 border-t border-gray-100">
                        <div class="max-w-2xl mx-auto relative">
                            <!-- Garis Dasar Abu-Abu Tepat di Titik Tengah Lingkaran (top: 16px) -->
                            <div class="absolute left-6 right-6 top-4 h-1 bg-gray-100 -translate-y-1/2 z-0"></div>
                            <!-- Garis Aktif Ungu -->
                            <div class="absolute left-6 top-4 h-1 bg-[#5B4E96] -translate-y-1/2 transition-all duration-500 z-0"
                                 style="width: {{ $step == 1 ? '0%' : ($step == 2 ? '33%' : ($step == 3 ? '66%' : 'calc(100% - 3rem)')) }};"></div>

                            <div class="flex justify-between items-start relative z-10">
                                <!-- Step 1 -->
                                <div class="flex flex-col items-center text-center w-28">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm">
                                        ✓
                                    </div>
                                    <span class="text-[11px] font-black text-gray-800 mt-2">Pengajuan Terkirim</span>
                                    <span class="text-[10px] text-gray-400">{{ $app->created_at->format('d M, H:i') }}</span>
                                </div>

                                <!-- Step 2 -->
                                <div class="flex flex-col items-center text-center w-28">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black {{ $step >= 2 ? 'bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                                        2
                                    </div>
                                    <span class="text-[11px] font-black {{ $step >= 2 ? 'text-[#5B4E96]' : 'text-gray-400' }} mt-2">Verifikasi Admin</span>
                                    <span class="text-[10px] text-gray-400">{{ $step >= 2 ? 'Terverifikasi' : '-' }}</span>
                                </div>

                                <!-- Step 3 -->
                                <div class="flex flex-col items-center text-center w-28">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black {{ $step >= 3 ? 'bg-[#5B4E96] text-white ring-4 ring-purple-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                                        3
                                    </div>
                                    <span class="text-[11px] font-black {{ $step >= 3 ? 'text-[#5B4E96]' : 'text-gray-400' }} mt-2">Dikerjakan</span>
                                    <span class="text-[10px] text-gray-400">{{ $step >= 3 ? 'Proses cetak' : '-' }}</span>
                                </div>

                                <!-- Step 4 -->
                                <div class="flex flex-col items-center text-center w-28">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black {{ $step >= 4 ? 'bg-emerald-600 text-white ring-4 ring-emerald-100 shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                                        4
                                    </div>
                                    <span class="text-[11px] font-black {{ $step >= 4 ? 'text-emerald-600' : 'text-gray-400' }} mt-2">Siap Diunduh</span>
                                    <span class="text-[10px] text-gray-400">E-Surat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white p-12 rounded-3xl border border-dashed border-gray-200 text-center">
                    <p class="text-xs text-gray-400">Saat ini Anda tidak memiliki permohonan surat yang sedang berjalan.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-user-layout>