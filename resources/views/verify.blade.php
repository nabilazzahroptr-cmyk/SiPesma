<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Keaslian Surat Digital - POLMED</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4 font-sans antialiased">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <!-- Header Kampus -->
        <div class="bg-slate-900 p-6 text-center text-white border-b border-slate-800">
            <h1 class="font-extrabold text-base tracking-wider">POLITEKNIK NEGERI MEDAN</h1>
            <p class="text-[11px] text-indigo-400 mt-0.5">Sistem Validasi Dokumen Akademik Digital (SIPESMA)</p>
        </div>

        <div class="p-6">
            @if($isValid)
                <!-- STATUS DOKUMEN VALID / ASLI -->
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-black uppercase tracking-wider">
                        DOKUMEN ASLI & TERVERIFIKASI
                    </span>
                    <p class="text-xs text-gray-400 mt-2">Dokumen resmi terdaftar di pangkalan data kampus.</p>
                </div>

                <!-- Rincian Informasi Surat (Data Sensitif Dilindungi) -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 space-y-3 text-xs mb-6">
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-400">Nomor Registrasi:</span>
                        <span class="font-mono font-bold text-indigo-600">{{ $application->tracking_code }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-400">Nama Mahasiswa:</span>
                        <span class="font-bold text-gray-800">{{ $application->user->nama }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-400">NIM:</span>
                        <span class="font-mono text-gray-700">
                            {{ substr($application->user->nim, 0, 4) . '****' . substr($application->user->nim, -2) }} (Terlindungi)
                        </span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-400">Jenis Dokumen:</span>
                        <span class="font-semibold text-gray-800 text-right">{{ $application->letterType->name }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-400">Divisi Penerbit:</span>
                        <span class="font-semibold text-gray-800">{{ $application->service->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tanggal Terbit:</span>
                        <span class="font-semibold text-gray-800">{{ $application->updated_at->format('d F Y') }}</span>
                    </div>
                </div>

                <!-- Sidik Jari Kriptografi (SHA-256 Checksum) -->
                <div class="p-3 bg-slate-900 rounded-xl text-white">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">SHA-256 Digital Fingerprint:</span>
                    <p class="font-mono text-[9px] text-emerald-400 break-all leading-tight">
                        {{ $application->verification_hash ?? 'Hash tersinkronisasi otomatis' }}
                    </p>
                </div>
            @else
                <!-- STATUS DOKUMEN TIDAK VALID / BELUM RESMI -->
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-black uppercase tracking-wider">
                        DOKUMEN TIDAK SAH
                    </span>
                    <p class="text-xs text-gray-500 mt-4 leading-relaxed">{{ $message }}</p>
                </div>
            @endif

            <div class="mt-6 text-center">
                <a href="/" class="text-xs font-bold text-indigo-600 hover:underline">&larr; Kembali ke Beranda SIPESMA</a>
            </div>
        </div>
    </div>
</body>
</html>