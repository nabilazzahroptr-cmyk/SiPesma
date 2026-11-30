<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Data Identitas Mahasiswa (Permanen)
            $table->string('nim')->nullable()->unique(); // Nullable untuk Admin & Superadmin
            $table->string('nama');
            $table->string('email_kampus')->unique();
            $table->string('password');
            $table->string('jurusan')->nullable();
            $table->string('program_studi')->nullable();
            $table->enum('jenjang', ['D3', 'D4', 'S1'])->nullable();

            // Role & Akses Layanan Admin
            $table->enum('role', ['superadmin', 'admin', 'user'])->default('user');
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();

            // Keamanan Biometrik Wajah (face-api.js)
            $table->longText('face_descriptor')->nullable(); // Vektor wajah terenkripsi
            $table->timestamp('face_lockout_until')->nullable(); // Waktu akun terkunci sementara
            $table->integer('face_failed_attempts')->default(0); // Hitungan gagal login wajah
            $table->integer('lockout_duration_minutes')->default(15); // Durasi kunci dapat diatur di profil
            
            // Lainnya
            $table->string('profile_photo_path')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel token reset password bawaan Laravel Breeze
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Tabel session (jika memakai database session)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};