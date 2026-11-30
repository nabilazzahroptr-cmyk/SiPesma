<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\LetterType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Superadmin (Menggunakan @polmed.ac.id)
        User::create([
            'nama'         => 'Super Administrator TU',
            'email_kampus' => 'superadmin@polmed.ac.id',
            'password'     => Hash::make('password123'),
            'role'         => 'superadmin',
        ]);

        // 2. Data Layanan & Admin Divisi (Menggunakan @polmed.ac.id)
        $servicesData = [
            [
                'name'        => 'Akademik',
                'slug'        => 'akademik',
                'description' => 'Pelayanan administrasi perkuliahan dan status mahasiswa',
                'admin_email' => 'admin.akademik@polmed.ac.id',
                'admin_name'  => 'Petugas Admin Akademik',
                'letters'     => [
                    ['name' => 'Surat Keterangan Aktif Kuliah', 'slug' => 'surat-keterangan-aktif-kuliah', 'description' => 'Surat resmi menyatakan mahasiswa aktif pada semester berjalan'],
                    ['name' => 'Surat Keterangan Terdaftar', 'slug' => 'surat-keterangan-terdaftar', 'description' => 'Surat keterangan mahasiswa terdaftar resmi di PDDIKTI'],
                    ['name' => 'Surat Permohonan Cuti Akademik (PKA)', 'slug' => 'surat-permohonan-cuti-akademik', 'description' => 'Pengajuan istirahat kuliah sementara'],
                ]
            ],
            [
                'name'        => 'Beasiswa & Keuangan',
                'slug'        => 'beasiswa-keuangan',
                'description' => 'Pelayanan rekomendasi beasiswa dan keringanan biaya UKT',
                'admin_email' => 'admin.beasiswa@polmed.ac.id',
                'admin_name'  => 'Petugas Admin Beasiswa & Keuangan',
                'letters'     => [
                    ['name' => 'Surat Rekomendasi Beasiswa', 'slug' => 'surat-rekomendasi-beasiswa', 'description' => 'Surat pengantar rekomendasi untuk mendaftar beasiswa internal/eksternal'],
                    ['name' => 'Permohonan Keringanan atau Penangguhan Biaya Kuliah', 'slug' => 'permohonan-keringanan-penangguhan-ukt', 'description' => 'Pengajuan keringanan atau perpanjangan batas pembayaran UKT'],
                ]
            ],
            [
                'name'        => 'Umum',
                'slug'        => 'umum',
                'description' => 'Pelayanan dispensasi perkuliahan dan rekomendasi program umum',
                'admin_email' => 'admin.umum@polmed.ac.id',
                'admin_name'  => 'Petugas Admin Umum',
                'letters'     => [
                    ['name' => 'Surat Permohonan Dispensasi Perkuliahan', 'slug' => 'surat-permohonan-dispensasi-perkuliahan', 'description' => 'Izin tidak mengikuti perkuliahan karena kegiatan/lomba/kesehatan'],
                    ['name' => 'Surat Permohonan Rekomendasi Program Pertukaran Mahasiswa', 'slug' => 'surat-rekomendasi-student-exchange', 'description' => 'Surat rekomendasi untuk program Student Exchange / PMM'],
                ]
            ],
        ];

        foreach ($servicesData as $data) {
            $service = Service::create([
                'name'        => $data['name'],
                'slug'        => $data['slug'],
                'description' => $data['description'],
            ]);

            // Buat Admin Divisi
            User::create([
                'nama'         => $data['admin_name'],
                'email_kampus' => $data['admin_email'],
                'password'     => Hash::make('password123'),
                'role'         => 'admin',
                'service_id'   => $service->id,
            ]);

            // Buat Jenis Surat
            foreach ($data['letters'] as $letter) {
                LetterType::create([
                    'service_id'  => $service->id,
                    'name'        => $letter['name'],
                    'slug'        => $letter['slug'],
                    'description' => $letter['description'],
                ]);
            }
        }

        // 3. Akun Mahasiswa Contoh (Menggunakan @students.polmed.ac.id)
        User::create([
            'nim'           => '2105172001',
            'nama'          => 'Mahasiswa Contoh Polmed',
            'email_kampus'  => 'mahasiswa@students.polmed.ac.id',
            'password'      => Hash::make('password123'),
            'jurusan'       => 'Teknik Komputer dan Informatika',
            'program_studi' => 'Teknik Komputer',
            'jenjang'       => 'D3',
            'role'          => 'user',
        ]);
    }
}