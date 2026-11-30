<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-gray-900">Log Aktivitas Petugas</h1>
        <p class="text-xs text-gray-400 mt-1">Rekam jejak audit keamanan seluruh tindakan dan penerbitan surat yang dilakukan.</p>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8F9FC] text-gray-400 uppercase font-black tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 whitespace-nowrap w-44">WAKTU</th>
                        <th class="px-6 py-4 whitespace-nowrap w-44">TINDAKAN</th>
                        <th class="px-6 py-4">KETERANGAN AKTIVITAS</th>
                        <th class="px-6 py-4 text-right whitespace-nowrap w-32">IP ADDRESS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-purple-50/20 transition">
                            <td class="px-6 py-4 text-gray-500 font-medium whitespace-nowrap">
                                {{ $log->created_at->format('d M Y, H:i:s') }} WIB
                            </td>
                            <!-- Kolom Tindakan Rapi & Tidak Berlapis -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96] whitespace-nowrap inline-flex items-center">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800 leading-relaxed">
                                {{ $log->description }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-gray-400 text-[11px] whitespace-nowrap">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-gray-400">
                                Belum ada catatan log aktivitas yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    </div>
</x-admin-layout>