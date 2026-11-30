<x-superadmin-layout>
    <script>
        window.superadminLetterMap = @json($letterPayload);
    </script>

    <div x-data="{
        serviceModal: {{ $errors->has('name') ? 'true' : 'false' }},
        letterModal: false,
        modalMode: 'create',
        targetServiceName: '',
        formAction: '',
        letterForm: {
            name: '',
            description: '',
            estimation: '1 - 2 Hari Kerja',
            prerequisites: 'KTM Aktif',
            formFields: [],
            fileFields: []
        },

        openCreateLetter(serviceId, serviceName, storeUrl) {
            this.modalMode = 'create';
            this.targetServiceName = serviceName;
            this.formAction = storeUrl;
            this.letterForm = {
                name: '',
                description: '',
                estimation: '1 - 2 Hari Kerja',
                prerequisites: 'KTM Aktif',
                formFields: [
                    { key: '', label: 'Keperluan Pengajuan Surat', type: 'textarea', placeholder: 'Jelaskan tujuan pembuatan surat...', options: '', required: true }
                ],
                fileFields: [
                    { key: 'ktm', label: 'KTM Aktif', hint: 'Format PDF/JPG/PNG (Maks. 5MB)', required: true }
                ]
            };
            this.letterModal = true;
        },

        openEditLetter(letterId) {
            const src = window.superadminLetterMap[letterId];
            if (!src) return;
            const cloned = JSON.parse(JSON.stringify(src));
            this.modalMode = 'edit';
            this.targetServiceName = cloned.service_name;
            this.formAction = cloned.update_url;
            this.letterForm = {
                name: cloned.name || '',
                description: cloned.description || '',
                estimation: cloned.estimation || '1 - 2 Hari Kerja',
                prerequisites: cloned.prerequisites || 'KTM Aktif',
                formFields: Array.isArray(cloned.form_fields) ? cloned.form_fields : [],
                fileFields: Array.isArray(cloned.file_fields) ? cloned.file_fields : []
            };
            this.letterModal = true;
        },

        addQuestion() {
            this.letterForm.formFields.push({
                key: '',
                label: '',
                type: 'text',
                placeholder: '',
                options: '',
                required: true
            });
        },

        removeQuestion(index) {
            this.letterForm.formFields.splice(index, 1);
        },

        addFileCategory() {
            this.letterForm.fileFields.push({
                key: '',
                label: '',
                hint: 'Format PDF/JPG/PNG (Maks. 5MB)',
                required: true
            });
        },

        removeFileCategory(index) {
            this.letterForm.fileFields.splice(index, 1);
        }
    }">

        <!-- Header Halaman + Tombol Tambah Layanan -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-black text-gray-900">Kelola Layanan & Sub Layanan</h1>
                    <span class="px-3 py-0.5 rounded-full text-xs font-black bg-purple-50 text-[#5B4E96]">{{ $services->count() }} Divisi</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Atur unit divisi layanan, katalog dokumen resmi, serta formulir dan berkas persyaratan mahasiswa.</p>
            </div>

            <button type="button" @click="serviceModal = true"
                    class="px-4 py-2.5 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-bold text-xs rounded-xl transition shadow-xs flex items-center space-x-1.5 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Layanan Baru</span>
            </button>
        </div>

        <!-- Flash Alert: Info Akun Admin yang Otomatis Dibuatkan -->
        @if(session('admin_created'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl shadow-xs">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="flex-1 text-xs">
                        <h3 class="font-black text-emerald-900">Layanan "{{ session('admin_created')['service'] }}" Berhasil Dibuat & Tersambung ke Halaman User!</h3>
                        <p class="text-emerald-700 mt-0.5">Akun Admin Divisi telah dibuat otomatis. Simpan kredensial berikut:</p>
                        <div class="mt-2 p-2.5 bg-white rounded-xl border border-emerald-200 font-mono text-[11px] flex flex-wrap gap-x-6 gap-y-1">
                            <div>Email: <strong class="text-gray-900">{{ session('admin_created')['email'] }}</strong></div>
                            <div>Sandi Sementara: <strong class="text-red-600">{{ session('admin_created')['password'] }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- GRID 2 KOLOM KARTU LAYANAN RINGKAS (GAMBAR 6) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($services as $service)
                <div class="bg-white rounded-3xl border border-gray-100 shadow-xs flex flex-col justify-between overflow-hidden">
                    <div>
                        <!-- Header Ringkas Kartu Layanan -->
                        <div class="p-4 border-b border-gray-100 bg-[#F8F9FC]/60 flex justify-between items-start gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center flex-wrap gap-2">
                                    <h3 class="text-sm font-black text-gray-900">{{ $service->name }}</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-purple-50 text-[#5B4E96] border border-purple-100">
                                        {{ $service->letterTypes->count() }} Jenis Surat
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-0.5 line-clamp-1">{{ $service->description ?? 'Tidak ada deskripsi layanan.' }}</p>
                                <div class="mt-2 inline-flex items-center px-2.5 py-0.5 bg-white border border-gray-200 text-gray-700 text-[10px] rounded-full font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                    Admin: <span class="font-mono ml-1 text-[#5B4E96] truncate max-w-[180px]">{{ $service->admins->first()->email_kampus ?? 'Belum ada' }}</span>
                                </div>
                            </div>

                            <form action="{{ route('superadmin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini beserta seluruh jenis surat dan akun adminnya?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-[10px] transition border border-red-100 whitespace-nowrap">
                                    Hapus Layanan
                                </button>
                            </form>
                        </div>

                        <!-- Daftar Jenis Surat Ringkas -->
                        <div class="p-4">
                            <div class="text-[10px] font-black uppercase tracking-wider text-gray-400 mb-2">
                                DAFTAR JENIS SURAT (SUB-LAYANAN)
                            </div>

                            <ul class="divide-y divide-gray-50 border border-gray-100 rounded-2xl overflow-hidden max-h-52 overflow-y-auto">
                                @forelse($service->letterTypes as $letter)
                                    <li class="px-3.5 py-2.5 flex justify-between items-center gap-2 hover:bg-purple-50/20 transition">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-gray-800 leading-snug truncate" title="{{ $letter->name }}">
                                                {{ $letter->name }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5 truncate">
                                                ⏱ {{ $letter->getEffectiveEstimation() }} • {{ count($letter->getEffectiveFormFields()) }} Pertanyaan • {{ count($letter->getEffectiveFileFields()) }} Berkas
                                            </div>
                                        </div>

                                        <!-- Tombol Edit & Hapus -->
                                        <div class="flex items-center gap-1.5 flex-shrink-0">
                                            <button type="button" @click="openEditLetter({{ $letter->id }})"
                                                    class="px-2.5 py-1 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] rounded-lg text-[11px] font-bold transition">
                                                Edit
                                            </button>

                                            <form action="{{ route('superadmin.letters.destroy', $letter) }}" method="POST" onsubmit="return confirm('Hapus jenis surat ini?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-[11px] font-bold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                @empty
                                    <li class="px-4 py-5 text-center text-[11px] text-gray-400 italic">
                                        Belum ada jenis surat pada divisi ini.
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Footer Kartu: Tambah Jenis Surat -->
                    <div class="px-4 pb-4">
                        <button type="button"
                                @click="openCreateLetter({{ $service->id }}, @js($service->name), '{{ route('superadmin.letters.store', $service) }}')"
                                class="w-full py-2 bg-purple-50 hover:bg-[#5B4E96] text-[#5B4E96] hover:text-white rounded-xl text-xs font-bold transition flex items-center justify-center space-x-1">
                            <span>+ Tambah Jenis Surat</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-xs p-12 text-center text-xs text-gray-400">
                    Belum ada divisi layanan. Klik tombol <strong>Tambah Layanan Baru</strong> di kanan atas untuk memulai.
                </div>
            @endforelse
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 1: TAMBAH DIVISI LAYANAN BARU -->
        <!-- ============================================================== -->
        <div x-show="serviceModal" x-cloak class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl" @click.away="serviceModal = false">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                        <h3 class="text-base font-black text-gray-900">Tambah Layanan Baru</h3>
                    </div>
                    <button type="button" @click="serviceModal = false" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
                </div>

                <form action="{{ route('superadmin.services.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Divisi Layanan <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kemahasiswaan"
                               class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl p-3 focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                        @error('name')
                            <span class="text-red-500 text-[11px] font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" placeholder="Penjelasan singkat tugas layanan divisi..."
                                  class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl p-3 focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">{{ old('description') }}</textarea>
                    </div>

                    <div class="p-3 bg-purple-50/70 border border-purple-100 rounded-2xl text-[11px] text-[#5B4E96] leading-relaxed">
                        Layanan baru akan <strong>otomatis tampil pada dropdown Layanan Mahasiswa</strong> dan dibuatkan <strong>1 akun Admin Divisi</strong> secara otomatis.
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" @click="serviceModal = false" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#5B4E96] hover:bg-[#4C3F82] text-white text-xs font-bold shadow-xs">
                            Simpan & Buat Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 2: TAMBAH / EDIT JENIS SURAT + FORM BUILDER MAHASISWA -->
        <!-- ============================================================== -->
        <div x-show="letterModal" x-cloak class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl max-h-[90vh] flex flex-col overflow-hidden" @click.away="letterModal = false">
                <!-- Header Modal -->
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-[#F8F9FC]">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#5B4E96] bg-purple-50 px-2.5 py-0.5 rounded-full"
                              x-text="'Divisi ' + targetServiceName"></span>
                        <h3 class="text-base font-black text-gray-900 mt-1"
                            x-text="modalMode === 'create' ? 'Tambah Jenis Surat & Pengaturan Formulir' : 'Edit Jenis Surat & Pengaturan Formulir'"></h3>
                    </div>
                    <button type="button" @click="letterModal = false" class="w-8 h-8 rounded-full bg-white border border-gray-200 text-gray-500 hover:text-gray-800 font-bold">&times;</button>
                </div>

                <!-- Body Form Scrollable -->
                <form :action="formAction" method="POST" class="flex-1 overflow-y-auto p-6 space-y-6">
                    @csrf
                    <template x-if="modalMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <input type="hidden" name="form_fields_json" :value="JSON.stringify(letterForm.formFields)">
                    <input type="hidden" name="file_fields_json" :value="JSON.stringify(letterForm.fileFields)">

                    <!-- BAGIAN A: INFORMASI KATALOG DOKUMEN RESMI (TAMPIL DI USER) -->
                    <div class="p-5 rounded-2xl bg-[#F8F9FC] border border-gray-100 space-y-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 rounded-full bg-[#5B4E96]"></div>
                            <h4 class="text-xs font-black uppercase tracking-wider text-gray-800">1. Informasi Katalog Dokumen Resmi (Tampil di Halaman User)</h4>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            <div class="md:col-span-2">
                                <label class="font-bold text-gray-700 block mb-1">Nama Jenis Surat <span class="text-red-500">*</span></label>
                                <input type="text" name="name" x-model="letterForm.name" required placeholder="Contoh: Surat Keterangan Aktif Kuliah"
                                       class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                            </div>

                            <div>
                                <label class="font-bold text-gray-700 block mb-1">Estimasi Pengerjaan <span class="text-red-500">*</span></label>
                                <input type="text" name="estimation" x-model="letterForm.estimation" required placeholder="Contoh: 1 - 2 Hari Kerja"
                                       class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                            </div>

                            <div>
                                <label class="font-bold text-gray-700 block mb-1">Prasyarat Dokumen <span class="text-red-500">*</span></label>
                                <input type="text" name="prerequisites" x-model="letterForm.prerequisites" required placeholder="Contoh: Slip UKT & Bukti KRS"
                                       class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                            </div>

                            <div class="md:col-span-2">
                                <label class="font-bold text-gray-700 block mb-1">Keterangan Surat</label>
                                <textarea name="description" rows="2" x-model="letterForm.description" placeholder="Penjelasan kegunaan surat pada Katalog Dokumen Resmi..."
                                          class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs focus:ring-[#5B4E96] focus:border-[#5B4E96]"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN B: PERTANYAAN FORMULIR ISIAN MAHASISWA -->
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                            <div>
                                <h4 class="text-xs font-black uppercase tracking-wider text-gray-800">2. Pertanyaan Formulir Isian Mahasiswa</h4>
                                <p class="text-[11px] text-gray-400">Atur kolom pertanyaan yang muncul saat mahasiswa mengajukan surat ini. Gunakan switcher untuk wajib/opsional.</p>
                            </div>
                            <button type="button" @click="addQuestion()"
                                    class="px-3.5 py-1.5 bg-purple-50 hover:bg-purple-100 text-[#5B4E96] rounded-xl text-xs font-bold transition whitespace-nowrap">
                                + Tambah Pertanyaan
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(field, index) in letterForm.formFields" :key="index">
                                <div class="p-3.5 rounded-2xl border border-gray-200 bg-white grid grid-cols-1 md:grid-cols-12 gap-3 items-center text-xs">
                                    <!-- Label Pertanyaan -->
                                    <div class="md:col-span-4">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Pertanyaan</label>
                                        <input type="text" x-model="field.label" required placeholder="Contoh: Instansi Tujuan"
                                               class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold focus:bg-white focus:ring-[#5B4E96]">
                                    </div>

                                    <!-- Tipe Input -->
                                    <div class="md:col-span-3">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Tipe Kolom</label>
                                        <select x-model="field.type" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold focus:bg-white focus:ring-[#5B4E96]">
                                            <option value="text">Teks Singkat</option>
                                            <option value="textarea">Paragraf / Alasan</option>
                                            <option value="number">Angka</option>
                                            <option value="date">Tanggal</option>
                                            <option value="select">Pilihan Dropdown</option>
                                        </select>
                                    </div>

                                    <!-- Placeholder / Opsi Dropdown -->
                                    <div class="md:col-span-3">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1"
                                               x-text="field.type === 'select' ? 'Opsi (Pisahkan Koma)' : 'Contoh / Petunjuk'"></label>
                                        <template x-if="field.type === 'select'">
                                            <input type="text" x-model="field.options" placeholder="Opsi A, Opsi B, Opsi C"
                                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs focus:bg-white">
                                        </template>
                                        <template x-if="field.type !== 'select'">
                                            <input type="text" x-model="field.placeholder" placeholder="Petunjuk pengisian..."
                                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs focus:bg-white">
                                        </template>
                                    </div>

                                    <!-- Switcher Wajib / Opsional + Hapus -->
                                    <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-2 pt-3 md:pt-4">
                                        <div class="flex items-center gap-1.5 cursor-pointer" @click="field.required = !field.required">
                                            <button type="button"
                                                    :class="field.required ? 'bg-[#5B4E96]' : 'bg-gray-200'"
                                                    class="relative inline-flex h-5 w-9 flex-shrink-0 rounded-full border-2 border-transparent transition-colors duration-200">
                                                <span :class="field.required ? 'translate-x-4' : 'translate-x-0'"
                                                      class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200"></span>
                                            </button>
                                            <span class="text-[10px] font-black" :class="field.required ? 'text-[#5B4E96]' : 'text-gray-400'"
                                                  x-text="field.required ? 'Wajib' : 'Opsional'"></span>
                                        </div>

                                        <button type="button" @click="removeQuestion(index)"
                                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Pertanyaan">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div x-show="letterForm.formFields.length === 0" class="p-4 rounded-2xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                                Belum ada pertanyaan tambahan. Klik <strong>+ Tambah Pertanyaan</strong> untuk menambahkan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN C: KATEGORI UPLOAD FILE / LAMPIRAN BERKAS -->
                    <div class="space-y-3 pt-4 border-t border-gray-100">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                            <div>
                                <h4 class="text-xs font-black uppercase tracking-wider text-gray-800">3. Kategori Upload File / Lampiran Berkas</h4>
                                <p class="text-[11px] text-gray-400">Tambahkan slot unggah dokumen pendukung dan atur apakah berkas wajib dilampirkan atau opsional.</p>
                            </div>
                            <button type="button" @click="addFileCategory()"
                                    class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold transition whitespace-nowrap">
                                + Tambah Kategori Upload File
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(fileItem, fIdx) in letterForm.fileFields" :key="fIdx">
                                <div class="p-3.5 rounded-2xl border border-gray-200 bg-white grid grid-cols-1 md:grid-cols-12 gap-3 items-center text-xs">
                                    <!-- Nama Berkas -->
                                    <div class="md:col-span-5">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Dokumen / Berkas Upload</label>
                                        <input type="text" x-model="fileItem.label" required placeholder="Contoh: Slip UKT / Surat Pengantar"
                                               class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold focus:bg-white focus:ring-[#5B4E96]">
                                    </div>

                                    <!-- Keterangan Berkas -->
                                    <div class="md:col-span-5">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Keterangan Format / Catatan</label>
                                        <input type="text" x-model="fileItem.hint" placeholder="Contoh: Format PDF/JPG maks. 5MB"
                                               class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs focus:bg-white">
                                    </div>

                                    <!-- Switcher Wajib / Opsional + Hapus -->
                                    <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-2 pt-3 md:pt-4">
                                        <div class="flex items-center gap-1.5 cursor-pointer" @click="fileItem.required = !fileItem.required">
                                            <button type="button"
                                                    :class="fileItem.required ? 'bg-[#5B4E96]' : 'bg-gray-200'"
                                                    class="relative inline-flex h-5 w-9 flex-shrink-0 rounded-full border-2 border-transparent transition-colors duration-200">
                                                <span :class="fileItem.required ? 'translate-x-4' : 'translate-x-0'"
                                                      class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200"></span>
                                            </button>
                                            <span class="text-[10px] font-black" :class="fileItem.required ? 'text-[#5B4E96]' : 'text-gray-400'"
                                                  x-text="fileItem.required ? 'Wajib' : 'Opsional'"></span>
                                        </div>

                                        <button type="button" @click="removeFileCategory(fIdx)"
                                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Kategori File">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div x-show="letterForm.fileFields.length === 0" class="p-4 rounded-2xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                                Tidak ada lampiran berkas. Klik <strong>+ Tambah Kategori Upload File</strong> jika surat membutuhkan dokumen lampiran.
                            </div>
                        </div>
                    </div>

                    <!-- Footer Modal -->
                    <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" @click="letterModal = false" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#5B4E96] hover:bg-[#4C3F82] text-white text-xs font-black shadow-sm">
                            Simpan Pengaturan Surat
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-superadmin-layout>