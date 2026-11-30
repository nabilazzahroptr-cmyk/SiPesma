<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIPESMA - Pelayanan Surat Berbasis Digital' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        /* Animasi notifikasi */
        .notif-item-enter { animation: notifSlideIn 0.3s ease-out; }
        .notif-item-leave { animation: notifSlideOut 0.35s ease-in forwards; }
        @keyframes notifSlideIn {
            from { opacity: 0; transform: translateX(30px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes notifSlideOut {
            0%   { opacity: 1; transform: translateX(0); max-height: 80px; margin-bottom: 0; }
            50%  { opacity: 0; transform: translateX(40px); max-height: 80px; }
            100% { opacity: 0; transform: translateX(40px); max-height: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; border-width: 0; }
        }
        .notif-all-leave { animation: notifFadeAll 0.5s ease-in forwards; }
        @keyframes notifFadeAll {
            0%   { opacity: 1; transform: scale(1); }
            60%  { opacity: 0; transform: scale(0.95); }
            100% { opacity: 0; max-height: 0; padding: 0; }
        }
    </style>
</head>
<body class="bg-[#F8F9FC] font-sans text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- NAVBAR MAHASISWA -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm"
        x-data="{
            openLayanan: false,
            openProfile: false,
            openNotif: false,
            badgeCount: {{ auth()->user()->notifications()->where('is_read', false)->count() }},
            notifications: [
                @foreach(auth()->user()->notifications()->latest()->take(10)->get() as $n)
                {
                    id: {{ $n->id }},
                    title: '{{ addslashes($n->title) }}',
                    message: '{{ addslashes(Str::limit($n->message, 60)) }}',
                    url: '{{ $n->url ? (parse_url($n->url, PHP_URL_PATH) ?: '#') : '#' }}',
                    is_read: {{ $n->is_read ? 'true' : 'false' }},
                    removing: false
                },
                @endforeach
            ],
            csrfToken: document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}',

            openNotifDropdown() {
                this.openNotif = !this.openNotif;
                if (this.openNotif && this.badgeCount > 0) {
                    // Mark all as read via AJAX
                    fetch('{{ route('notifications.mark-all-read') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(() => {
                        this.badgeCount = 0;
                        this.notifications.forEach(n => n.is_read = true);
                    });
                }
            },

            deleteSingle(notifId) {
                // Tandai animasi keluar
                let idx = this.notifications.findIndex(n => n.id === notifId);
                if (idx === -1) return;
                this.notifications[idx].removing = true;

                // Hapus via AJAX
                fetch('/notifications/' + notifId, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).then(res => {
                    if (res.ok) {
                        setTimeout(() => {
                            this.notifications = this.notifications.filter(n => n.id !== notifId);
                        }, 380);
                    }
                });
            },

            deleteAll() {
                // Animate semua keluar
                this.notifications.forEach(n => n.removing = true);

                fetch('{{ route('notifications.destroy-all') }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).then(res => {
                    if (res.ok) {
                        setTimeout(() => {
                            this.notifications = [];
                            this.badgeCount = 0;
                        }, 550);
                    }
                });
            }
        }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- 1. Logo SIPESMA -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('user.home') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#5B4E96] rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-md">
                            S
                        </div>
                        <div>
                            <span class="text-base font-black tracking-tight text-gray-900 block leading-tight">SIPESMA</span>
                            <span class="text-[9px] uppercase tracking-wider text-gray-400 font-bold block leading-none">Pelayanan Surat Berbasis Digital</span>
                        </div>
                    </a>
                </div>

                <!-- 2. Navigasi Tengah (Pill Style) -->
                <nav class="hidden md:flex items-center space-x-2">
                    <!-- Dashboard -->
                    <a href="{{ route('user.home') }}" class="px-5 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('user.home') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:text-[#5B4E96] hover:bg-gray-50' }}">
                        Dashboard
                    </a>

                    <!-- Dropdown Layanan (Dinamis Mengikuti Superadmin) -->
                    @php
                        $navServices = \App\Models\Service::orderBy('id')->get();
                    @endphp
                    <div class="relative" @click.away="openLayanan = false">
                        <button @click="openLayanan = !openLayanan" class="flex items-center px-4 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('user.services.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:text-[#5B4E96] hover:bg-gray-50' }}">
                            <span>Layanan</span>
                            <svg class="w-3.5 h-3.5 ml-1 transition-transform" :class="{'rotate-180': openLayanan}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="openLayanan" x-cloak x-transition class="absolute left-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                            @forelse($navServices as $navSrv)
                                <a href="{{ route('user.services.show', $navSrv->slug) }}"
                                   class="block px-4 py-2.5 text-xs font-bold transition {{ request()->is('layanan/' . $navSrv->slug) ? 'bg-purple-50 text-[#5B4E96]' : 'text-gray-700 hover:bg-purple-50 hover:text-[#5B4E96]' }}">
                                    {{ $navSrv->name }}
                                </a>
                            @empty
                                <span class="block px-4 py-2.5 text-xs text-gray-400 italic">Belum ada layanan tersedia</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Riwayat -->
                    <a href="{{ route('user.history') }}" class="px-5 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('user.history') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:text-[#5B4E96] hover:bg-gray-50' }}">
                        Riwayat
                    </a>

                    <!-- Draf -->
                    <a href="{{ route('user.drafts.index') }}" class="px-5 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('user.drafts.*') ? 'bg-[#5B4E96] text-white shadow-sm' : 'text-gray-600 hover:text-[#5B4E96] hover:bg-gray-50' }}">
                        Draf
                    </a>
                </nav>

                <!-- 3. Kanan: Lonceng Notifikasi & Profil -->
                <div class="flex items-center space-x-4">

                    <!-- Lonceng Notifikasi (Alpine.js reactive) -->
                    <div class="relative">
                        <button @click="openNotifDropdown()" class="relative p-2 text-gray-500 hover:text-[#5B4E96] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <!-- Badge angka (hilang setelah di-klik) -->
                            <span x-show="badgeCount > 0" x-cloak
                                  x-transition:leave="transition ease-in duration-300"
                                  x-transition:leave-start="opacity-100 scale-100"
                                  x-transition:leave-end="opacity-0 scale-0"
                                  class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center"
                                  x-text="badgeCount">
                            </span>
                        </button>

                        <!-- Dropdown Notifikasi -->
                        <div x-show="openNotif" x-cloak @click.away="openNotif = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">

                            <!-- Header -->
                            <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-[#5B4E96]/5 to-transparent">
                                <span class="text-xs font-black text-gray-800">Notifikasi</span>
                                <template x-if="notifications.length > 0">
                                    <button @click="deleteAll()"
                                            class="text-[10px] font-bold text-red-500 hover:text-red-700 hover:underline transition-colors duration-200 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus Semua
                                    </button>
                                </template>
                            </div>

                            <!-- List Notifikasi -->
                            <div class="max-h-72 overflow-y-auto">
                                <template x-for="(notif, index) in notifications" :key="notif.id">
                                    <div class="relative group border-b border-gray-50 last:border-0"
                                         :class="notif.removing ? 'notif-item-leave' : 'notif-item-enter'">
                                        <div class="flex items-start px-4 py-3 hover:bg-purple-50/60 transition-colors duration-200">
                                            <!-- Icon surat -->
                                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-[#5B4E96]/10 flex items-center justify-center mr-3 mt-0.5">
                                                <svg class="w-4 h-4 text-[#5B4E96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </div>
                                            <!-- Konten -->
                                            <a :href="notif.url" class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-800 leading-snug" x-text="notif.title"></p>
                                                <p class="text-[11px] text-gray-500 mt-0.5 leading-snug truncate" x-text="notif.message"></p>
                                            </a>
                                            <!-- Tombol Hapus (✕) -->
                                            <button @click.prevent.stop="deleteSingle(notif.id)"
                                                    class="flex-shrink-0 ml-2 w-6 h-6 rounded-full flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 opacity-0 group-hover:opacity-100 transition-all duration-200"
                                                    title="Hapus notifikasi">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <!-- Empty State -->
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-10 text-center">
                                        <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-gray-100 flex items-center justify-center">
                                            <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        </div>
                                        <p class="text-xs font-bold text-gray-400">Belum ada notifikasi</p>
                                        <p class="text-[10px] text-gray-300 mt-1">Semua notifikasi telah dihapus</p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Profil User -->
                    <div class="relative" @click.away="openProfile = false">
                        <button @click="openProfile = !openProfile" class="flex items-center space-x-2.5 p-1 rounded-full hover:bg-gray-50 transition">
                            <div class="w-9 h-9 rounded-full bg-[#5B4E96] text-white flex items-center justify-center text-xs font-extrabold shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-xs font-black text-gray-800 leading-tight">{{ Str::limit(auth()->user()->nama, 16) }}</div>
                                <div class="text-[10px] text-indigo-600 font-bold leading-tight">{{ auth()->user()->nim }}</div>
                            </div>
                        </button>

                        <div x-show="openProfile" x-cloak x-transition class="absolute right-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <div class="text-xs font-black text-gray-800">{{ auth()->user()->nama }}</div>
                                <div class="text-[10px] text-gray-500">{{ auth()->user()->email_kampus }}</div>
                            </div>
                            <a href="{{ route('user.settings') }}" class="block px-4 py-2 text-xs font-bold text-gray-700 hover:bg-purple-50 hover:text-[#5B4E96]">
                                Pengaturan Akun
                            </a>
                            <button type="button"
                                    @click="openProfile = false; window.dispatchEvent(new CustomEvent('open-logout-modal'))"
                                    class="w-full text-left px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50">
                                Keluar (Logout)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-100 mt-12 py-6 text-xs text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p>&copy; {{ date('Y') }} SIPESMA - Politeknik Negeri. Hak Cipta Dilindungi.</p>
            <p>Pusat Data & Sistem Informasi Akademik</p>
        </div>
    </footer>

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
                <button type="button" onclick="open = false"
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