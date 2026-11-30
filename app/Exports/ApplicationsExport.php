<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class ApplicationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?Collection $cachedApplications = null;
    protected array $activeFormKeys = [];

    // Kamus Label Header Kolom Isian Formulir
    protected array $fieldLabels = [
        // Layanan Akademik (Surat Aktif Kuliah & Terdaftar)
        'tahun_akademik'       => 'Tahun Akademik',
        'semester'             => 'Semester Saat Ini',
        'ttl'                  => 'Tempat Tanggal Lahir',
        'kelas'                => 'Kelas',
        'nama_ortu'            => 'Nama Orang Tua',
        'pekerjaan_ortu'       => 'Pekerjaan Orang Tua',
        'nip_ortu'             => 'NIP/NRP Orang Tua',
        'golongan_ortu'        => 'Pangkat & Golongan Orang Tua',
        'pangkat_ortu'         => 'Pangkat & Golongan Orang Tua',
        'instansi_tujuan'      => 'Instansi Tujuan',
        'alamat_instansi'      => 'Alamat Instansi',
        'tujuan_pembuatan'     => 'Keperluan / Tujuan Surat',
        'tujuan_surat'         => 'Keperluan / Tujuan Surat',

        // Layanan Akademik: Cuti Akademik (PKA)
        'semester_cuti'        => 'Semester Cuti',
        'tahun_akademik_cuti'  => 'Tahun Akademik Cuti',
        'tgl_mulai_cuti'       => 'Tanggal Mulai Cuti',
        'tgl_aktif_kembali'    => 'Tanggal Rencana Aktif Kembali',
        'alasan_cuti'          => 'Alasan Pengajuan Cuti',
        'keterangan_tambahan'  => 'Keterangan Tambahan',

        // Layanan Beasiswa & Keuangan
        'nama_beasiswa'        => 'Nama Beasiswa',
        'ipk'                  => 'IPK Terakhir',
        'penyelenggara'        => 'Penyelenggara Beasiswa',
        'alasan_beasiswa'      => 'Alasan Pengajuan Rekomendasi',

        // Keringanan UKT
        'golongan_ukt'         => 'Golongan UKT',
        'nominal_ukt'          => 'Nominal UKT',
        'penghasilan_bulanan'  => 'Penghasilan per Bulan',
        'jumlah_tanggungan'    => 'Jumlah Tanggungan',
        'jenis_permohonan'     => 'Jenis Permohonan UKT',
        'alasan_keringanan'    => 'Alasan Pengajuan Keringanan UKT',

        // Layanan Umum: Dispensasi Perkuliahan
        'jenis_dispensasi'     => 'Jenis Dispensasi',
        'nama_kegiatan'        => 'Nama Kegiatan / Acara',
        'tgl_mulai'            => 'Tanggal Mulai Dispensasi',
        'tgl_selesai'          => 'Tanggal Selesai Dispensasi',
        'matakuliah'           => 'Mata Kuliah Ditinggalkan',
        'dosen_pengampu'       => 'Nama Dosen Pengampu',
        'alasan_dispensasi'    => 'Alasan Pengajuan Dispensasi',

        // Layanan Umum: Pertukaran Mahasiswa (Exchange / PMM)
        'nama_program'         => 'Nama Program Pertukaran',
        'kampus_tujuan'        => 'Perguruan Tinggi / Mitra Tujuan',
        'periode_program'      => 'Periode Program',
        'alasan_mengikuti'     => 'Alasan Mengikuti Program',
    ];

    public function __construct(
        protected ?string $status = null,
        protected ?string $startDate = null,
        protected ?string $endDate = null,
        protected ?array $selectedIds = null,
        protected ?string $letterType = null
    ) {}

    /**
     * Memuat data permohonan dan menyaring kolom yang hanya ada datanya
     */
    protected function loadApplications(): Collection
    {
        if ($this->cachedApplications !== null) {
            return $this->cachedApplications;
        }

        $query = Application::with(['user', 'letterType'])
            ->where('service_id', Auth::user()->service_id);

        if (!empty($this->selectedIds)) {
            $query->whereIn('id', $this->selectedIds);
        } else {
            if ($this->letterType) {
                $query->where('letter_type_id', $this->letterType);
            }
            if ($this->status) {
                $query->where('status', $this->status);
            }
            if ($this->startDate && $this->endDate) {
                $query->whereBetween('created_at', [
                    $this->startDate . ' 00:00:00', 
                    $this->endDate . ' 23:59:59'
                ]);
            }
        }

        $this->cachedApplications = $query->latest()->get();

        // Cari field form_data yang benar-benar diisi pada data yang diekspor
        $detectedKeys = [];
        foreach ($this->cachedApplications as $app) {
            if (is_array($app->form_data)) {
                foreach ($app->form_data as $key => $val) {
                    // Abaikan token dan data internal
                    if (in_array($key, ['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'draft_id', 'attachments'])) {
                        continue;
                    }

                    // Hanya sertakan jika nilainya ada (tidak kosong dan bukan strip "-")
                    if (!is_null($val)) {
                        $str = is_array($val) ? implode('', $val) : (string)$val;
                        if (trim($str) !== '' && trim($str) !== '-' && trim($str) !== 'null') {
                            if (!in_array($key, $detectedKeys)) {
                                $detectedKeys[] = $key;
                            }
                        }
                    }
                }
            }
        }

        // Urutan logis kolom agar rapi saat dibaca di Excel
        $preferredOrder = [
            'tahun_akademik', 'semester', 'ttl', 'kelas',
            'nama_ortu', 'pekerjaan_ortu', 'nip_ortu', 'golongan_ortu', 'pangkat_ortu',
            'instansi_tujuan', 'alamat_instansi', 'tujuan_pembuatan', 'tujuan_surat',
            'semester_cuti', 'tahun_akademik_cuti', 'tgl_mulai_cuti', 'tgl_aktif_kembali', 'alasan_cuti', 'keterangan_tambahan',
            'nama_beasiswa', 'ipk', 'penyelenggara', 'alasan_beasiswa',
            'golongan_ukt', 'nominal_ukt', 'penghasilan_bulanan', 'jumlah_tanggungan', 'jenis_permohonan', 'alasan_keringanan',
            'jenis_dispensasi', 'nama_kegiatan', 'tgl_mulai', 'tgl_selesai', 'matakuliah', 'dosen_pengampu', 'alasan_dispensasi',
            'nama_program', 'kampus_tujuan', 'periode_program', 'alasan_mengikuti',
        ];

        usort($detectedKeys, function($a, $b) use ($preferredOrder) {
            $posA = array_search($a, $preferredOrder);
            $posB = array_search($b, $preferredOrder);
            $posA = $posA === false ? 999 : $posA;
            $posB = $posB === false ? 999 : $posB;
            return $posA <=> $posB;
        });

        $this->activeFormKeys = $detectedKeys;

        return $this->cachedApplications;
    }

    public function collection(): Collection
    {
        return $this->loadApplications();
    }

    public function headings(): array
    {
        $this->loadApplications();

        // 1. Kolom Identitas Mahasiswa (Pasti Ada)
        $headers = [
            'Kode Tiket',
            'Tanggal Masuk',
            'NIM',
            'Nama Mahasiswa',
            'Jurusan',
            'Program Studi',
            'Jenjang',
            'Jenis Surat',
            'Email Tujuan',
        ];

        // 2. Kolom Isian Formulir Dinamis (HANYA YANG SESUAI KATEGORI SURAT / YANG TERISI)
        foreach ($this->activeFormKeys as $key) {
            $headers[] = $this->fieldLabels[$key] ?? ucwords(str_replace('_', ' ', $key));
        }

        // 3. Status & Catatan
        $headers[] = 'Status Permohonan';
        $headers[] = 'Catatan Petugas';

        return $headers;
    }

    public function map($app): array
    {
        $this->loadApplications();

        // 1. Data Identitas Dasar
        $row = [
            $app->tracking_code,
            $app->created_at->format('d/m/Y H:i'),
            $app->user->nim ?? '-',
            $app->user->nama ?? '-',
            $app->user->jurusan ?? '-',
            $app->user->program_studi ?? '-',
            $app->user->jenjang ?? '-',
            $app->letterType->name ?? '-',
            $app->email_tujuan ?? ($app->user->email_kampus ?? '-'),
        ];

        // 2. Data Isian Form Dinamis (Hanya mencetak kolom yang ada pada kategori surat tersebut)
        $d = $app->form_data ?? [];
        foreach ($this->activeFormKeys as $key) {
            $val = $d[$key] ?? '-';
            if (is_array($val)) {
                $val = implode(', ', $val);
            }
            $row[] = (string)$val !== '' ? $val : '-';
        }

        // 3. Status & Catatan Petugas
        $row[] = strtoupper($app->status);
        $row[] = $app->catatan_admin ?? '-';

        return $row;
    }
}