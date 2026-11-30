<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Superadmin - SIPESMA' }}</title>
         @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="bg-[#F8F9FC] font-sans text-gray-800 antialiased flex min-h-screen">
    <!-- SIDEBAR NAVIGASI SUPERADMIN -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between shadow-xs flex-shrink-0 min-h-screen sticky top-0 h-screen overflow-y-auto">
        <div class="p-6">
            <!-- Header Logo & Badge Superadmin -->
            <div class="mb-6">
                <a href="{{ route('superadmin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-[#5B4E96] rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <span class="text-base font-black tracking-tight text-gray-900 block leading-tight">SIPESMA</span>
                    </div>
                </a>

                <div class="mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96] border border-purple-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#5B4E96] mr-1.5"></span>
                        Superadmin Pusat TU
                    </span>
                </div>
            </div>

            <!-- Menu Navigasi Tanpa Judul Kategori -->
            <nav class="space-y-1.5">
                <a href="{{ route('superadmin.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('superadmin.dashboard') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span>Dasbor Superadmin</span>
                </a>

                <a href="{{ route('superadmin.services.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('superadmin.services.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span>Kelola Layanan</span>
                </a>

                <a href="{{ route('superadmin.accounts.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('superadmin.accounts.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span>Kelola Akun</span>
                </a>
            </nav>
        </div>

        <!-- Info Profil & Tombol Keluar Sistem -->
        <div class="p-6 border-t border-gray-100">
            <div class="px-3.5 mb-3">
                <div class="text-xs font-bold text-gray-900 truncate">{{ auth()->user()->nama }}</div>
                <div class="text-[10px] text-gray-400 truncate">{{ auth()->user()->email_kampus }}</div>
            </div>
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
                <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs font-bold flex items-center space-x-2 shadow-xs">
                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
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