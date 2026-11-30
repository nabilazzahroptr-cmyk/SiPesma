<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaceAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\SuperadminAuthController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ApplicationController as UserApplicationController;
use App\Http\Controllers\User\AccountSettingsController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\Superadmin\ServiceController;
use App\Http\Controllers\Superadmin\AccountController;
use App\Http\Controllers\Public\VerificationController;
use App\Http\Controllers\SecureDownloadController;
use App\Http\Controllers\NotificationController;

// 1. HALAMAN UTAMA WEB 
Route::get('/', [FaceAuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [FaceAuthController::class, 'showLoginForm']);
Route::get('/login-face', [FaceAuthController::class, 'showLoginForm'])->name('face.login.form');

// Endpoint API Biometrik Mahasiswa
Route::get('/check-student-status', [FaceAuthController::class, 'checkStudentStatus'])->name('student.check');
Route::post('/login-face/verify', [FaceAuthController::class, 'verifyFace'])->name('face.login.verify');

// Fallback Login Password Mahasiswa (Hanya jika lolos syarat 2 periode gagal)
Route::get('/login-password', [AuthenticatedSessionController::class, 'create'])->name('login.password');
Route::post('/login-password', [AuthenticatedSessionController::class, 'store']);

// Registrasi Mahasiswa
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// 2. JALUR LOGIN TERPISAH KHUSUS ADMIN DIVISI
Route::prefix('portal-admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
});

// 3. JALUR LOGIN TERPISAH KHUSUS SUPERADMIN
Route::prefix('portal-superadmin')->group(function () {
    Route::get('/login', [SuperadminAuthController::class, 'showLoginForm'])->name('superadmin.login');
    Route::post('/login', [SuperadminAuthController::class, 'login']);
});

// Verifikasi Publik QR Code & Download Aman
Route::get('/verifikasi/{tracking_code}', [VerificationController::class, 'verify'])->name('document.verify');
Route::get('/secure-download/{application}/{key}', [SecureDownloadController::class, 'downloadAttachment'])->middleware(['auth', 'throttle:30,1'])->name('secure.download');

// ==================== AREA LOGIN MAHASISWA ====================
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('user.home');
    Route::get('/face-registration', [FaceAuthController::class, 'showRegistrationForm'])->name('face.register.form');
    Route::post('/face-registration', [FaceAuthController::class, 'storeFaceDescriptor'])->name('face.register.store');

    // Menu Layanan
    Route::get('/layanan/{slug}', [UserApplicationController::class, 'showService'])->name('user.services.show');
    Route::post('/permohonan/store', [UserApplicationController::class, 'store'])->name('user.applications.store');
    Route::get('/permohonan/{tracking_code}', [UserApplicationController::class, 'showTracking'])->name('user.applications.tracking');
    Route::post('/permohonan/{application}/follow-up', [UserApplicationController::class, 'followUp'])->name('user.applications.followup');

    // Menu Draf
    Route::get('/draf', [UserApplicationController::class, 'draftsIndex'])->name('user.drafts.index');
    Route::post('/draf/store', [UserApplicationController::class, 'saveDraft'])->name('user.drafts.store');
    Route::delete('/draf/{application}', [UserApplicationController::class, 'destroyDraft'])->name('user.drafts.destroy');

    // Menu Riwayat & Unduh ZIP Semua Surat
    Route::get('/riwayat', [UserApplicationController::class, 'history'])->name('user.history');
    Route::get('/riwayat/download-all-zip', [UserApplicationController::class, 'downloadAllZip'])->name('user.history.download-zip');
    Route::get('/riwayat/preview/{application}', [UserApplicationController::class, 'previewCompletedLetter'])->name('user.history.preview');
    Route::get('/riwayat/download/{application}', [UserApplicationController::class, 'downloadCompletedLetter'])->name('user.history.download');

    Route::get('/pengaturan-akun', [AccountSettingsController::class, 'index'])->name('user.settings');
    Route::put('/pengaturan-akun/password', [AccountSettingsController::class, 'updatePassword'])->name('user.settings.password');
    Route::put('/pengaturan-akun/lockout', [AccountSettingsController::class, 'updateLockoutDuration'])->name('user.settings.lockout');
    Route::delete('/pengaturan-akun/delete', [AccountSettingsController::class, 'deleteAccount'])->name('user.settings.delete');
});

// ==================== ROUTE BERSAMA SEMUA ROLE LOGIN ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/destroy-all', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroySingle'])->name('notifications.destroy');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// ==================== AREA LOGIN ADMIN DIVISI ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dasbor Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Alur Dokumen Persuratan (Halaman A - E)
    Route::get('/verifikasi', [AdminApplicationController::class, 'pageVerifikasi'])->name('verifikasi'); // Halaman A
    Route::get('/antrean', [AdminApplicationController::class, 'pageAntrean'])->name('antrean');         // Halaman B
    Route::get('/pengerjaan', [AdminApplicationController::class, 'pagePengerjaan'])->name('pengerjaan'); // Halaman C
    Route::get('/selesai', [AdminApplicationController::class, 'pageSelesai'])->name('selesai');         // Halaman D
    Route::get('/ditolak', [AdminApplicationController::class, 'pageDitolak'])->name('ditolak');         // Halaman E

        // 3. Aksi Perubahan Status
    Route::post('/applications/{application}/verify', [AdminApplicationController::class, 'verifyApplication'])->name('applications.verify');
    Route::post('/applications/{application}/reject', [AdminApplicationController::class, 'rejectApplication'])->name('applications.reject');
    Route::post('/applications/{application}/start-work', [AdminApplicationController::class, 'startWorkApplication'])->name('applications.start-work');
    Route::post('/applications/{application}/complete', [AdminApplicationController::class, 'completeApplication'])->name('applications.complete');
    Route::put('/applications/{application}/update-status', [AdminApplicationController::class, 'updateStatus'])->name('applications.update-status'); 

    // 4. Menu Manajemen & Akun
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index'); // Permohonan Surat (Semua)
    Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/download/{key}', [AdminApplicationController::class, 'downloadAttachment'])->name('applications.download');
    Route::get('/applications/{application}/preview-attachment/{key}', [AdminApplicationController::class, 'previewAttachment'])->name('applications.preview-attachment');
    Route::get('/applications/{application}/preview-letter', [AdminApplicationController::class, 'previewLetter'])->name('applications.preview-letter');
    Route::get('/export-excel', [AdminApplicationController::class, 'exportExcel'])->name('applications.export');

    // 5. Notifikasi Admin
    Route::get('/notifikasi', [AdminApplicationController::class, 'notificationsIndex'])->name('notifications.index');
    Route::get('/notifikasi/{notification}/buka', [AdminApplicationController::class, 'openNotification'])->name('notifications.open');
    Route::delete('/notifikasi/{notification}', [AdminApplicationController::class, 'destroyNotification'])->name('notifications.destroy');
    Route::delete('/notifikasi-destroy-all', [AdminApplicationController::class, 'destroyAllNotifications'])->name('notifications.destroy-all');

    // 6. Log Aktivitas
    Route::get('/log-aktivitas', [AdminApplicationController::class, 'activityLogsIndex'])->name('activity-logs.index');

    // 7. Ubah Sandi Akun
    Route::get('/profil', [AdminApplicationController::class, 'profileIndex'])->name('profile.index');
    Route::put('/profil/password', [AdminApplicationController::class, 'updatePassword'])->name('profile.password');
});

// ==================== AREA LOGIN SUPERADMIN ====================
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/announcement', [SuperadminDashboardController::class, 'updateAnnouncement'])->name('announcement.update');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::post('/services/{service}/letters', [ServiceController::class, 'storeLetterType'])->name('letters.store');
    Route::put('/letters/{letterType}', [ServiceController::class, 'updateLetterType'])->name('letters.update');
    Route::delete('/letters/{letterType}', [ServiceController::class, 'destroyLetterType'])->name('letters.destroy');

    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts/{user}/reset-password', [AccountController::class, 'resetPassword'])->name('accounts.reset-password');
    Route::patch('/accounts/{user}/toggle-status', [AccountController::class, 'toggleStatus'])->name('accounts.toggle-status');
    Route::delete('/accounts/{user}', [AccountController::class, 'destroy'])->name('accounts.destroy');
});