<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Superadmin - Pelayanan Surat Digital' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- NAVIGATION DRAWER / SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between shadow-2xl flex-shrink-0 min-h-screen">
            <div>
                <!-- Header Drawer -->
                <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
                    <span class="text-indigo-400 font-extrabold text-lg tracking-wider">SIPESAT</span>
                    <span class="ml-2 text-xs uppercase px-2 py-0.5 bg-indigo-600 text-white rounded font-bold">Superadmin</span>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-6 px-4 space-y-1">
                    <!-- 1. Dashboard -->
                    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-lg transition {{ request()->routeIs('superadmin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>

                    <!-- 2. Kelola Akun -->
                    <a href="{{ route('superadmin.accounts.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-lg transition {{ request()->routeIs('superadmin.accounts.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Kelola Akun
                    </a>

                    <!-- 3. Kelola Layanan & Sub Layanan -->
                    <a href="{{ route('superadmin.services.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-lg transition {{ request()->routeIs('superadmin.services.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Kelola Layanan
                    </a>
                </nav>
            </div>

            <!-- Profile & Logout Bottom -->
            <div class="p-4 bg-slate-950 border-t border-slate-800">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-white truncate max-w-[130px]">{{ auth()->user()->nama }}</div>
                        <div class="text-xs text-slate-400">Superadmin TU</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-red-400 rounded-lg hover:bg-slate-800 transition" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-8 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</body>
</html>