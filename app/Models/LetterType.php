<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterType extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'name',
        'slug',
        'description',
        'estimation',
        'prerequisites',
        'form_fields',
        'file_fields',
    ];

    protected function casts(): array
    {
        return [
            'form_fields' => 'array',
            'file_fields' => 'array',
        ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function getEffectiveEstimation(): string
    {
        if (!empty($this->estimation)) {
            return $this->estimation;
        }
        return $this->matchPreset()['estimation'] ?? '1 - 2 Hari Kerja';
    }

    public function getEffectivePrerequisites(): string
    {
        if (!empty($this->prerequisites)) {
            return $this->prerequisites;
        }
        return $this->matchPreset()['prerequisites'] ?? 'KTM Aktif';
    }

    public function getEffectiveFormFields(): array
    {
        if (is_array($this->form_fields)) {
            return $this->form_fields;
        }
        return $this->matchPreset()['form_fields'] ?? [];
    }

    public function getEffectiveFileFields(): array
    {
        if (is_array($this->file_fields)) {
            return $this->file_fields;
        }
        return $this->matchPreset()['file_fields'] ?? [];
    }

    public function matchPreset(): ?array
    {
        $slug = (string) $this->slug;
        $presets = static::defaultPresets();

        foreach ($presets as $key => $preset) {
            if (str_contains($slug, $key)) {
                return $preset;
            }
        }

        return null;
    }

    public static function defaultPresets(): array
    {
        $aktifFields = [
            ['key' => 'tahun_akademik', 'label' => 'Tahun Akademik', 'type' => 'text', 'placeholder' => '2024/2025', 'options' => '', 'required' => true],
            ['key' => 'semester', 'label' => 'Semester Saat Ini', 'type' => 'text', 'placeholder' => 'Contoh: Semester 4', 'options' => '', 'required' => true],
            ['key' => 'ttl', 'label' => 'Tempat Tanggal Lahir', 'type' => 'text', 'placeholder' => 'Medan, 14 Mei 2003', 'options' => '', 'required' => true],
            ['key' => 'kelas', 'label' => 'Kelas', 'type' => 'text', 'placeholder' => 'Contoh: TI-4A', 'options' => '', 'required' => true],
            ['key' => 'nama_ortu', 'label' => 'Nama Orangtua', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => false],
            ['key' => 'pekerjaan_ortu', 'label' => 'Pekerjaan Orangtua', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => false],
            ['key' => 'nip_ortu', 'label' => 'NIP/NRP Orangtua', 'type' => 'text', 'placeholder' => 'Kosongkan jika bukan ASN/TNI/POLRI', 'options' => '', 'required' => false],
            ['key' => 'golongan_ortu', 'label' => 'Pangkat dan Gol/Ruang Orangtua', 'type' => 'text', 'placeholder' => 'Contoh: Pembina / IV-a', 'options' => '', 'required' => false],
            ['key' => 'instansi_tujuan', 'label' => 'Nama Instansi yang Dituju', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
            ['key' => 'alamat_instansi', 'label' => 'Alamat Instansi', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => false],
            ['key' => 'tujuan_pembuatan', 'label' => 'Tujuan Pembuatan Surat', 'type' => 'textarea', 'placeholder' => 'Pengurusan Tunjangan Gaji Orang Tua / Syarat Beasiswa', 'options' => '', 'required' => true],
        ];

        $aktifFiles = [
            ['key' => 'slip_ukt', 'label' => 'Slip UKT', 'hint' => 'Format PDF/JPG/PNG (Maks. 5MB)', 'required' => true],
            ['key' => 'bukti_registrasi', 'label' => 'Bukti Registrasi Portal Mahasiswa', 'hint' => 'Format PDF/JPG/PNG (Maks. 5MB)', 'required' => true],
        ];

        return [
            'aktif-kuliah' => [
                'description'   => 'Bukti legalitas status mahasiswa terdaftar aktif untuk tunjangan orang tua, beasiswa eksternal, atau magang.',
                'estimation'    => '1 - 2 Hari Kerja',
                'prerequisites' => 'Slip UKT & Bukti KRS',
                'form_fields'   => $aktifFields,
                'file_fields'   => $aktifFiles,
            ],
            'terdaftar' => [
                'description'   => 'Bukti legalitas mahasiswa terdaftar resmi di pangkalan data kampus.',
                'estimation'    => '1 - 2 Hari Kerja',
                'prerequisites' => 'Slip UKT & Bukti KRS',
                'form_fields'   => $aktifFields,
                'file_fields'   => $aktifFiles,
            ],
            'cuti' => [
                'description'   => 'Penangguhan perkuliahan resmi sementara tanpa kehilangan hak status kemahasiswaan institusi.',
                'estimation'    => '3 - 5 Hari Kerja',
                'prerequisites' => 'KTM & Dokumen Alasan',
                'form_fields'   => [
                    ['key' => 'tahun_akademik', 'label' => 'Tahun Akademik Saat Ini', 'type' => 'text', 'placeholder' => '2024/2025', 'options' => '', 'required' => true],
                    ['key' => 'semester', 'label' => 'Semester Saat Ini', 'type' => 'text', 'placeholder' => 'Contoh: Semester 4', 'options' => '', 'required' => true],
                    ['key' => 'semester_cuti', 'label' => 'Semester yang Akan Diambil Cuti', 'type' => 'text', 'placeholder' => 'Contoh: Semester 5', 'options' => '', 'required' => true],
                    ['key' => 'tahun_akademik_cuti', 'label' => 'Tahun Akademik Cuti', 'type' => 'text', 'placeholder' => '2025/2026', 'options' => '', 'required' => true],
                    ['key' => 'tgl_mulai_cuti', 'label' => 'Tanggal Mulai Cuti', 'type' => 'date', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'tgl_aktif_kembali', 'label' => 'Tanggal Rencana Aktif Kembali', 'type' => 'date', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'alasan_cuti', 'label' => 'Alasan Pengajuan Cuti', 'type' => 'textarea', 'placeholder' => 'Masalah kesehatan / kendala ekonomi / alasan keluarga', 'options' => '', 'required' => true],
                    ['key' => 'keterangan_tambahan', 'label' => 'Keterangan Tambahan', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => false],
                ],
                'file_fields'   => [
                    ['key' => 'ktm', 'label' => 'KTM', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'bukti_pendukung', 'label' => 'Surat Keterangan Pendukung', 'hint' => 'Opsional jika ada dokumen tambahan', 'required' => false],
                ],
            ],
            'beasiswa' => [
                'description'   => 'Surat pengantar rekomendasi resmi untuk persyaratan beasiswa internal maupun eksternal.',
                'estimation'    => '2 - 3 Hari Kerja',
                'prerequisites' => 'KTM, Transkrip & CV',
                'form_fields'   => [
                    ['key' => 'nama_beasiswa', 'label' => 'Nama Beasiswa', 'type' => 'text', 'placeholder' => 'Beasiswa Djarum / KIP-K', 'options' => '', 'required' => true],
                    ['key' => 'ipk', 'label' => 'IPK Terakhir', 'type' => 'text', 'placeholder' => 'Contoh: 3.82', 'options' => '', 'required' => true],
                    ['key' => 'penyelenggara', 'label' => 'Nama Penyelenggara Beasiswa', 'type' => 'text', 'placeholder' => 'Djarum Foundation / Kemendikbud', 'options' => '', 'required' => true],
                    ['key' => 'periode_beasiswa', 'label' => 'Periode Beasiswa', 'type' => 'text', 'placeholder' => 'Contoh: 2025/2026', 'options' => '', 'required' => true],
                    ['key' => 'tujuan_beasiswa', 'label' => 'Tujuan Pengajuan Beasiswa', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'alasan_rekomendasi', 'label' => 'Alasan Membutuhkan Surat Rekomendasi', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => true],
                ],
                'file_fields'   => [
                    ['key' => 'ktm', 'label' => 'KTM', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'transkrip', 'label' => 'Transkrip Nilai', 'hint' => 'Format PDF', 'required' => true],
                    ['key' => 'cv', 'label' => 'CV', 'hint' => 'Jika diperlukan oleh penyelenggara', 'required' => false],
                    ['key' => 'info_beasiswa', 'label' => 'Info/Persyaratan Beasiswa', 'hint' => 'Poster / buku panduan beasiswa', 'required' => true],
                ],
            ],
            'keringanan' => [
                'description'   => 'Fasilitas penyesuaian golongan UKT atau penundaan pembayaran bagi mahasiswa berkendala finansial.',
                'estimation'    => '3 - 5 Hari Kerja',
                'prerequisites' => 'KTM, KK & Slip Gaji',
                'form_fields'   => [
                    ['key' => 'semester', 'label' => 'Semester Saat Ini', 'type' => 'text', 'placeholder' => 'Contoh: Semester 4', 'options' => '', 'required' => true],
                    ['key' => 'golongan_ukt', 'label' => 'Golongan UKT', 'type' => 'text', 'placeholder' => 'Contoh: Golongan 3', 'options' => '', 'required' => true],
                    ['key' => 'nominal_ukt', 'label' => 'Nominal UKT', 'type' => 'text', 'placeholder' => 'Contoh: Rp 2.500.000', 'options' => '', 'required' => true],
                    ['key' => 'nama_ortu', 'label' => 'Nama Orang Tua/Wali', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'pekerjaan_ortu', 'label' => 'Pekerjaan Orang Tua/Wali', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'penghasilan_bulanan', 'label' => 'Penghasilan per Bulan', 'type' => 'text', 'placeholder' => 'Contoh: Rp 1.500.000', 'options' => '', 'required' => true],
                    ['key' => 'jumlah_tanggungan', 'label' => 'Jumlah Anggota Keluarga Tanggungan', 'type' => 'number', 'placeholder' => 'Contoh: 3', 'options' => '', 'required' => true],
                    ['key' => 'jenis_permohonan', 'label' => 'Jenis Permohonan', 'type' => 'select', 'placeholder' => '', 'options' => 'Keringanan Penurunan Golongan UKT, Penangguhan Batas Waktu Pembayaran', 'required' => true],
                    ['key' => 'alamat_tinggal', 'label' => 'Alamat Tempat Tinggal', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'alasan_pengajuan', 'label' => 'Alasan Pengajuan', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'kondisi_ekonomi', 'label' => 'Kondisi Ekonomi Keluarga Saat Ini', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'penjelasan_kesulitan', 'label' => 'Penjelasan Kondisi yang Menyebabkan Kesulitan Pembayaran', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => false],
                ],
                'file_fields'   => [
                    ['key' => 'ktm', 'label' => 'KTM', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'kk', 'label' => 'Kartu Keluarga (KK)', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'slip_gaji', 'label' => 'Bukti Penghasilan Orang Tua', 'hint' => 'Slip gaji / surat keterangan penghasilan', 'required' => true],
                    ['key' => 'ukt_terakhir', 'label' => 'Bukti Bayar UKT Terakhir', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                ],
            ],
            'dispensasi' => [
                'description'   => 'Izin resmi meninggalkan perkuliahan untuk kegiatan lomba, dinas organisasi kampus, atau sakit.',
                'estimation'    => '1 - 2 Hari Kerja',
                'prerequisites' => 'KTM & Bukti Kegiatan',
                'form_fields'   => [
                    ['key' => 'jenis_dispensasi', 'label' => 'Jenis Dispensasi', 'type' => 'select', 'placeholder' => '', 'options' => 'Kegiatan Organisasi, Lomba / Kompetisi, Kegiatan Kampus, Kesehatan / Sakit, Keperluan Lainnya', 'required' => true],
                    ['key' => 'nama_kegiatan', 'label' => 'Nama Kegiatan atau Keperluan', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'tgl_mulai', 'label' => 'Tanggal Mulai Dispensasi', 'type' => 'date', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'tgl_selesai', 'label' => 'Tanggal Selesai Dispensasi', 'type' => 'date', 'placeholder' => '', 'options' => '', 'required' => true],
                    ['key' => 'matakuliah', 'label' => 'Mata Kuliah yang Ditinggalkan', 'type' => 'text', 'placeholder' => 'Contoh: Pemrograman Web, Jaringan Komputer', 'options' => '', 'required' => true],
                    ['key' => 'dosen_pengampu', 'label' => 'Nama Dosen Pengampu', 'type' => 'text', 'placeholder' => '', 'options' => '', 'required' => false],
                    ['key' => 'alasan_dispensasi', 'label' => 'Alasan Pengajuan Dispensasi', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => true],
                ],
                'file_fields'   => [
                    ['key' => 'ktm', 'label' => 'KTM', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'bukti_kegiatan', 'label' => 'Undangan/Bukti Kegiatan', 'hint' => 'Surat tugas / undangan resmi', 'required' => true],
                    ['key' => 'surat_dokter', 'label' => 'Surat Dokter (Jika Sakit)', 'hint' => 'Opsional khusus izin sakit', 'required' => false],
                ],
            ],
            'exchange' => [
                'description'   => 'Rekomendasi akademik untuk program student exchange, PMM, maupun IISMA.',
                'estimation'    => '2 - 4 Hari Kerja',
                'prerequisites' => 'KTM & Syarat Program',
                'form_fields'   => [
                    ['key' => 'kampus_tujuan', 'label' => 'Nama Perguruan Tinggi Tujuan', 'type' => 'text', 'placeholder' => 'Contoh: Universiti Teknologi Malaysia', 'options' => '', 'required' => true],
                    ['key' => 'nama_program', 'label' => 'Nama Program Pertukaran Mahasiswa', 'type' => 'text', 'placeholder' => 'PMM / IISMA / Erasmus', 'options' => '', 'required' => true],
                    ['key' => 'periode_pelaksanaan', 'label' => 'Periode Pelaksanaan', 'type' => 'text', 'placeholder' => 'Contoh: Semester Ganjil 2025/2026', 'options' => '', 'required' => true],
                    ['key' => 'tujuan_program', 'label' => 'Tujuan Mengikuti Program', 'type' => 'textarea', 'placeholder' => '', 'options' => '', 'required' => true],
                ],
                'file_fields'   => [
                    ['key' => 'ktm', 'label' => 'KTM', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                    ['key' => 'dokumen_program', 'label' => 'Dokumen Persyaratan Program', 'hint' => 'Format PDF/JPG/PNG', 'required' => true],
                ],
            ],
        ];
    }
}