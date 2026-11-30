<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Layanan - SIPESMA' }}</title>
       @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#F8F9FC] font-sans text-gray-800 antialiased flex min-h-screen">

    @php
        $adminServiceId = auth()->user()->service_id;
        $countMasuk = \App\Models\Application::where('service_id', $adminServiceId)->where('status', 'dikirim')->count();
        $countVerifikasi = \App\Models\Application::where('service_id', $adminServiceId)->where('status', 'diverifikasi')->count();
        $countDikerjakan = \App\Models\Application::where('service_id', $adminServiceId)->where('status', 'dikerjakan')->count();
        $countSelesai = \App\Models\Application::where('service_id', $adminServiceId)->where('status', 'selesai')->count();
        $countDitolak = \App\Models\Application::where('service_id', $adminServiceId)->where('status', 'ditolak')->count();
        $countNotif = auth()->user()->notifications()->where('is_read', false)->count();
    @endphp

    <!-- SIDEBAR NAVIGASI (GAMBAR 1 & 2) -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between shadow-xs flex-shrink-0 min-h-screen sticky top-0 h-screen overflow-y-auto">
        <div class="p-6">
            <!-- 1. Header Logo & Badge Admin Layanan -->
            <div class="mb-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-[#5B4E96] rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <span class="text-base font-black tracking-tight text-gray-900 block leading-tight">SIPESMA</span>
                    </div>
                </a>
                
                <div class="mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96] border border-purple-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#5B4E96] mr-1.5"></span>
                        Admin Layanan {{ auth()->user()->service->name ?? 'Divisi' }}
                    </span>
                </div>
            </div>

            <!-- 2. Section: ALUR SURAT (Hanya Dasbor Admin) -->
            <div class="mb-6">
                <div class="text-[10px] font-black uppercase tracking-wider text-gray-400 mb-2 px-3">
                    ALUR SURAT
                </div>
                <nav class="space-y-1">
                    <!-- Dasbor Admin -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>Dasbor Admin</span>
                    </a>
                </nav>
            </div>

            <!-- 3. Section: MANAJEMEN & AKUN -->
            <div>
                <div class="text-[10px] font-black uppercase tracking-wider text-gray-400 mb-2 px-3">
                    MANAJEMEN & AKUN
                </div>
                <nav class="space-y-1">
                    <!-- Permohonan Surat -->
                    <a href="{{ route('admin.applications.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.applications.index') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>Permohonan Surat</span>
                    </a>

                    <!-- Notifikasi -->
                    <a href="{{ route('admin.notifications.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.notifications.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>Notifikasi</span>
                        @if($countNotif > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-500 text-white">{{ $countNotif }} baru</span>
                        @endif
                    </a>

                    <!-- Log Aktivitas -->
                    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>Log Aktivitas</span>
                    </a>

                    <!-- Ubah Sandi Akun -->
                    <a href="{{ route('admin.profile.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.profile.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>Ubah Sandi Akun</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- 4. Tombol Keluar Sistem -->
        <div class="p-6 border-t border-gray-100">
            <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-logout-modal'))"
                    class="w-full flex items-center px-3.5 py-2.5 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 transition">
                <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Keluar Sistem</span>
            </button>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-8 overflow-y-auto max-w-7xl mx-auto w-full">
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold flex items-center space-x-2 shadow-xs">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs font-bold flex items-center space-x-2 shadow-xs">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>
    <!-- POP-UP KONFIRMASI LOGOUT -->
    <div x-data="{ open: false }"
         @open-logout-modal.window="open = true"
         @keydown.escape.window="open = false"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-gray-100"
             @click.away="open = false">
            <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-600 mx-auto flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </div>
            <h3 class="text-base font-black text-gray-900 mb-1">Yakin Ingin Keluar?</h3>
            <p class="text-xs text-gray-400 mb-6 leading-relaxed">
                Sesi login Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman masuk.
            </p>
            <div class="flex space-x-3">
                <button type="button" @click="open = false"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs transition shadow-xs">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>