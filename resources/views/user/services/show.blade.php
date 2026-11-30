<x-user-layout>
    @php
        $schemasPayload = [];
        foreach ($service->letterTypes as $lt) {
            $schemasPayload[$lt->id] = [
                'id'          => $lt->id,
                'name'        => $lt->name,
                'form_fields' => $lt->getEffectiveFormFields(),
                'file_fields' => $lt->getEffectiveFileFields(),
            ];
        }

        $initialFormValues = array_merge(
            $draft->form_data ?? [],
            old() ?: []
        );

        $existingDraftFiles = $draft->file_attachments ?? [];
    @endphp

    <script>
        window.userLetterSchemas = @json($schemasPayload);
        window.userInitialFormValues = @json($initialFormValues);
        window.userExistingDraftFiles = @json($existingDraftFiles);
    </script>

    <div x-data="{
        selectedLetterId: '{{ old('letter_type_id', $draft->letter_type_id ?? '') }}',
        schemas: window.userLetterSchemas || {},
        formValues: window.userInitialFormValues || {},
        existingFiles: window.userExistingDraftFiles || {},

        get activeLetter() {
            return this.schemas[this.selectedLetterId] || null;
        },

        selectFromCatalog(id) {
            this.selectedLetterId = String(id);
            document.getElementById('letterFormSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },

        parseOptions(raw) {
            if (!raw) return [];
            return String(raw).split(',').map(s => s.trim()).filter(Boolean);
        },

        submitAsDraft() {
            if (!this.selectedLetterId) {
                alert('Silakan pilih Jenis Surat terlebih dahulu sebelum menyimpan draf.');
                return;
            }
            const form = document.getElementById('letterForm');
            form.noValidate = true;
            form.action = '{{ route('user.drafts.store') }}';
            form.submit();
        }
    }">

        <!-- 1. KATALOG DOKUMEN RESMI (DINAMIS DARI SUPERADMIN) -->
        <div class="mb-10">
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-2.5 h-2.5 rounded-full bg-[#5B4E96]"></div>
                <h2 class="text-sm font-black text-gray-900">Katalog Dokumen Resmi (Layanan {{ $service->name }})</h2>
            </div>

            <div class="space-y-3">
                @forelse($service->letterTypes as $lt)
                    <div @click="selectFromCatalog({{ $lt->id }})"
                         class="bg-white p-5 rounded-2xl border border-gray-100 hover:border-[#5B4E96]/50 cursor-pointer shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4 transition">
                        <div class="flex items-center space-x-3.5">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#5B4E96] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-black text-gray-900">{{ $lt->name }}</h3>
                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $lt->description ?: 'Dokumen layanan resmi mahasiswa Politeknik Negeri Medan.' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-6 text-left md:text-right flex-shrink-0 text-xs">
                            <div>
                                <span class="text-[10px] text-gray-400 block">Estimasi</span>
                                <strong class="text-gray-800">{{ $lt->getEffectiveEstimation() }}</strong>
                            </div>
                            <div>
                                <span class="text-[10px] text-gray-400 block">Prasyarat</span>
                                <strong class="text-gray-800">{{ $lt->getEffectivePrerequisites() }}</strong>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-2xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                        Belum ada jenis surat yang tersedia pada layanan ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ALERT VALIDASI JIKA ADA KOLOM WAJIB BELUM TERISI -->
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-700 font-bold space-y-1">
                <div>Mohon periksa kembali isian formulir Anda:</div>
                <ul class="list-disc list-inside font-medium text-[11px]">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 2. FORM PENGAJUAN SURAT DINAMIS -->
        <div id="letterFormSection" class="mb-10">
            @if($draft)
                <div class="mb-6 p-4 bg-purple-50 border border-purple-200 rounded-2xl flex justify-between items-center">
                    <div>
                        <span class="text-xs font-mono font-bold text-[#5B4E96] block">Nomor Draf: {{ $draft->tracking_code }}</span>
                        <p class="text-[11px] text-gray-600 mt-0.5">Kelola formulir pengajuan surat yang tersimpan sementara. Lanjutkan pengisian kapan saja sebelum dikirimkan.</p>
                    </div>
                    <span class="px-3 py-1 bg-white text-[#5B4E96] rounded-full text-xs font-black shadow-sm">Mode Draf (Dapat Diedit)</span>
                </div>
            @endif

            <form id="letterForm" action="{{ route('user.applications.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                @if($draft)
                    <input type="hidden" name="draft_id" value="{{ $draft->id }}">
                @endif

                <!-- DROPDOWN PILIH SURAT -->
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm mb-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-purple-50 text-[#5B4E96] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                        </div>
                        <div>
                            <label for="letter_type_id" class="text-xs font-black uppercase text-gray-800 block">PILIH SURAT YANG INGIN DIBUAT</label>
                            <p class="text-[11px] text-gray-400">Pilih jenis surat untuk memunculkan formulir isian sesuai persyaratan</p>
                        </div>
                    </div>

                    <select name="letter_type_id" id="letter_type_id" x-model="selectedLetterId" required
                            class="w-full bg-gray-50 border-gray-200 rounded-xl text-xs font-bold text-gray-800 focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach($service->letterTypes as $lt)
                            <option value="{{ $lt->id }}">{{ $lt->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- CONTAINER FORMULIR TERBUKA -->
                <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                    <div class="flex justify-between items-start border-b border-gray-100 pb-5 mb-6">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#5B4E96] bg-purple-50 px-2.5 py-1 rounded-md">
                                FORMULIR PENGAJUAN TERBUKA
                            </span>
                            <h2 class="text-xl font-black text-gray-900 mt-2"
                                x-text="activeLetter ? activeLetter.name : 'Silakan Pilih Surat Terlebih Dahulu'">
                            </h2>
                        </div>
                    </div>

                    <!-- DATA MAHASISWA TERKUNCI OTOMATIS -->
                    <div class="bg-[#F8F9FC] rounded-2xl p-5 border border-gray-100 mb-8">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-black text-gray-700">DATA MAHASISWA TERVERIFIKASI</span>
                            <span class="text-[10px] font-bold text-[#5B4E96] bg-purple-50 px-2 py-0.5 rounded">Terkunci Otomatis</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                            <div><span class="text-gray-400 block text-[11px]">Nama Lengkap</span><strong class="text-gray-800">{{ $user->nama }}</strong></div>
                            <div><span class="text-gray-400 block text-[11px]">Nomor Induk Mahasiswa</span><strong class="text-gray-800">{{ $user->nim }}</strong></div>
                            <div><span class="text-gray-400 block text-[11px]">Jurusan</span><strong class="text-gray-800">{{ $user->jurusan }}</strong></div>
                            <div><span class="text-gray-400 block text-[11px]">Program Studi</span><strong class="text-gray-800">{{ $user->program_studi }}</strong></div>
                        </div>
                    </div>

                    <!-- PLACEHOLDER SAAT BELUM PILIH SURAT -->
                    <div x-show="!activeLetter" class="py-10 text-center text-xs text-gray-400 border border-dashed border-gray-200 rounded-2xl">
                        Pilih salah satu jenis surat pada dropdown di atas atau klik kartu pada Katalog Dokumen Resmi untuk mulai mengisi formulir.
                    </div>

                    <!-- PERTANYAAN & UPLOAD BERKAS DINAMIS -->
                    <template x-if="activeLetter">
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                <!-- Email Pengiriman Resmi -->
                                <div class="md:col-span-2">
                                    <label class="font-bold block mb-1">Email Pengiriman Resmi <span class="text-red-500">*</span></label>
                                    <input type="email" name="email_tujuan" required
                                           value="{{ old('email_tujuan', $draft->email_tujuan ?? $user->email_kampus) }}"
                                           class="w-full bg-[#F8F9FC] border-gray-200 rounded-xl text-xs focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                                </div>

                                <!-- Loop Pertanyaan dari Superadmin -->
                                <template x-for="field in activeLetter.form_fields" :key="field.key">
                                    <div :class="field.type === 'textarea' ? 'md:col-span-2' : ''">
                                        <label class="font-bold block mb-1">
                                            <span x-text="field.label"></span>
                                            <span x-show="field.required" class="text-red-500 ml-0.5">*</span>
                                            <span x-show="!field.required" class="text-[10px] text-gray-400 font-normal ml-1">(Opsional)</span>
                                        </label>

                                        <template x-if="field.type === 'textarea'">
                                            <textarea :name="field.key" rows="2"
                                                      x-model="formValues[field.key]"
                                                      :placeholder="field.placeholder || ''"
                                                      :required="Boolean(field.required)"
                                                      class="w-full bg-[#F8F9FC] border-gray-200 rounded-xl text-xs focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]"></textarea>
                                        </template>

                                        <template x-if="field.type === 'select'">
                                            <select :name="field.key"
                                                    x-model="formValues[field.key]"
                                                    :required="Boolean(field.required)"
                                                    class="w-full bg-[#F8F9FC] border-gray-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                                                <option value="">-- Pilih Opsi --</option>
                                                <template x-for="opt in parseOptions(field.options)" :key="opt">
                                                    <option :value="opt" x-text="opt"></option>
                                                </template>
                                            </select>
                                        </template>

                                        <template x-if="!['textarea', 'select'].includes(field.type)">
                                            <input :type="field.type || 'text'"
                                                   :name="field.key"
                                                   x-model="formValues[field.key]"
                                                   :placeholder="field.placeholder || ''"
                                                   :required="Boolean(field.required)"
                                                   class="w-full bg-[#F8F9FC] border-gray-200 rounded-xl text-xs focus:bg-white focus:ring-[#5B4E96] focus:border-[#5B4E96]">
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <!-- Loop Kategori Upload Berkas dari Superadmin -->
                            <template x-if="activeLetter.file_fields && activeLetter.file_fields.length > 0">
                                <div class="pt-5 border-t border-gray-100">
                                    <div class="text-xs font-black uppercase tracking-wider text-gray-700 mb-3">
                                        DOKUMEN PERSYARATAN LAMPIRAN
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <template x-for="file in activeLetter.file_fields" :key="file.key">
                                            <div class="bg-[#F8F9FC] p-4 rounded-2xl border border-gray-200">
                                                <div class="flex items-center justify-between gap-2 mb-1">
                                                    <label class="text-xs font-bold text-gray-800" x-text="'UPLOAD ' + file.label"></label>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black"
                                                          :class="file.required ? 'bg-red-50 text-red-600' : 'bg-gray-200 text-gray-600'"
                                                          x-text="file.required ? 'Wajib' : 'Opsional'"></span>
                                                </div>
                                                <p class="text-[10px] text-gray-400 mb-2" x-text="file.hint || 'Format PDF/JPG/PNG (Maks. 5MB)'"></p>

                                                <template x-if="existingFiles[file.key]">
                                                    <span class="text-[10px] text-emerald-600 font-bold block mb-1.5">✓ Berkas sudah tersimpan di draf</span>
                                                </template>

                                                <input type="file"
                                                       :name="'attachments[' + file.key + ']'"
                                                       :required="Boolean(file.required) && !existingFiles[file.key]"
                                                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#5B4E96] file:text-white cursor-pointer">
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- TOMBOL AKSI: SIMPAN DRAF & KIRIM -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8 mt-8 border-t border-gray-100">
                        <button type="button" @click="submitAsDraft()" class="w-full sm:w-auto px-6 py-3 bg-purple-50 text-[#5B4E96] hover:bg-purple-100 font-bold rounded-2xl text-xs flex items-center justify-center space-x-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                            <span>Simpan Draf Pengajuan</span>
                        </button>

                        <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-[#5B4E96] hover:bg-[#4C3F82] text-white font-black rounded-2xl text-xs flex items-center justify-center space-x-2 transition shadow-md">
                            <span>Kirim</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</x-user-layout>