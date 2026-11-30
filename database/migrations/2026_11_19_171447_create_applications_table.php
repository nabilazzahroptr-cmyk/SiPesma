<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('letter_type_id')->constrained('letter_types')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('tracking_code')->unique(); // Kode lacak unik (cth: REQ-20240101-ABCD)
            
            // Status Progress Stepper
            $table->enum('status', ['dikirim', 'diverifikasi', 'dikerjakan', 'selesai', 'ditolak'])->default('dikirim');
            $table->text('catatan_admin')->nullable(); // Alasan jika ditolak atau catatan revisi
            $table->string('email_tujuan'); // Email tujuan pengiriman surat selesai
            
            // Data Dinamis Form & File
            $table->json('form_data'); // Menyimpan isian form spesifik surat (JSON)
            $table->json('file_attachments')->nullable(); // Menyimpan path file upload (KTM, KK, dll)
            
            // Output & Integritas Surat (Poin Keamanan 2 & 5)
            $table->string('completed_letter_path')->nullable(); // File PDF surat resmi dari admin
            $table->string('verification_hash')->nullable(); // SHA-256 hash untuk validasi keaslian
            
            // Fitur Follow-Up
            $table->timestamp('last_follow_up_at')->nullable(); // Waktu terakhir mahasiswa follow-up
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};