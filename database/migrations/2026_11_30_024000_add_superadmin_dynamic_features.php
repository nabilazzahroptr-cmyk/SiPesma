<?php

use App\Models\LetterType;
use App\Models\SystemSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah status aktif akun di tabel users
        if (!Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('role');
            });
        }

        // 2. Tambah kolom katalog & form dinamis di tabel letter_types
        Schema::table('letter_types', function (Blueprint $table) {
            if (!Schema::hasColumn('letter_types', 'estimation')) {
                $table->string('estimation')->nullable()->after('description');
            }
            if (!Schema::hasColumn('letter_types', 'prerequisites')) {
                $table->string('prerequisites')->nullable()->after('estimation');
            }
            if (!Schema::hasColumn('letter_types', 'form_fields')) {
                $table->json('form_fields')->nullable()->after('prerequisites');
            }
            if (!Schema::hasColumn('letter_types', 'file_fields')) {
                $table->json('file_fields')->nullable()->after('form_fields');
            }
        });

        // 3. Buat tabel system_settings untuk Banner Pengumuman Mahasiswa
        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        SystemSetting::setValue(
            'announcement_text',
            'Periode Pengajuan Surat Semester Genap 2024/2025 Aktif hingga 15 Maret 2025'
        );
        SystemSetting::setValue('announcement_active', '1');

        // 4. Isi otomatis konfigurasi surat yang sudah ada agar siap diedit di Superadmin
        foreach (LetterType::all() as $lt) {
            $preset = $lt->matchPreset();
            if ($preset) {
                $lt->update([
                    'description'   => $lt->description ?: $preset['description'],
                    'estimation'    => $lt->estimation ?: $preset['estimation'],
                    'prerequisites' => $lt->prerequisites ?: $preset['prerequisites'],
                    'form_fields'   => $lt->form_fields ?? $preset['form_fields'],
                    'file_fields'   => $lt->file_fields ?? $preset['file_fields'],
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');

        Schema::table('letter_types', function (Blueprint $table) {
            $cols = array_filter(
                ['estimation', 'prerequisites', 'form_fields', 'file_fields'],
                fn($c) => Schema::hasColumn('letter_types', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        if (Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};