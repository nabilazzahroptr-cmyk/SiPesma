<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-gray-900">Ubah Sandi Akun Petugas</h1>
        <p class="text-xs text-gray-400 mt-1">Kelola keamanan kredensial akun staf admin layanan Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Info Akun -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-purple-50 text-[#5B4E96] font-black text-xl flex items-center justify-center mb-4">
                {{ strtoupper(substr($admin->nama, 0, 2)) }}
            </div>
            <h3 class="text-base font-black text-gray-900">{{ $admin->nama }}</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $admin->email_kampus }}</p>
            <div class="mt-4 pt-4 border-t border-gray-100 text-xs space-y-2">
                <div class="text-gray-400">Divisi Layanan:</div>
                <div class="font-bold text-[#5B4E96]">{{ $admin->service->name ?? 'Admin Divisi' }}</div>
            </div>
        </div>

        <!-- Form Ubah Password -->
        <div class="md:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
            <h2 class="text-base font-black text-gray-900 mb-4">Ganti Kata Sandi</h2>

            <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full text-xs border border-gray-200 rounded-xl p-3 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    @error('current_password') <span class="text-red-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full text-xs border border-gray-200 rounded-xl p-3 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                    @error('password') <span class="text-red-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full text-xs border border-gray-200 rounded-xl p-3 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-6 py-3 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition shadow-xs">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>