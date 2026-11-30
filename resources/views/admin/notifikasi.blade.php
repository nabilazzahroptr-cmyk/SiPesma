<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-black text-gray-900">Notifikasi Petugas TU</h1>
            <p class="text-xs text-gray-400 mt-1">Pemberitahuan masuk dan tindak lanjut (follow-up) dari mahasiswa.</p>
        </div>

        @if($notifications->count() > 0)
            <form action="{{ route('admin.notifications.destroy-all') }}" method="POST" onsubmit="return confirm('Hapus semua riwayat notifikasi?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hapus Semua Notifikasi</span>
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden divide-y divide-gray-50">
        @forelse($notifications as $n)
            <div class="p-5 flex items-start justify-between hover:bg-purple-50/30 transition">
                <div class="flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-gray-900">{{ $n->title }}</h4>
                        <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $n->message }}</p>
                        <span class="text-[10px] text-gray-400 mt-2 block font-medium">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2 flex-shrink-0 ml-4">
                        @if($n->url)
                        <a href="{{ route('admin.notifications.open', $n) }}" class="px-3.5 py-1.5 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] font-bold text-xs rounded-xl transition">
                            Tinjau Surat &rarr;
                        </a>
                    @endif
                    <form action="{{ route('admin.notifications.destroy', $n) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition" title="Hapus Notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-xs text-gray-400">
                Tidak ada notifikasi aktif.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</x-admin-layout>