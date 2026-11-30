<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Models\LetterType;
use App\Exports\ApplicationsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    // ========================================================
    // 5 HALAMAN ALUR PERSURATAN
    // ========================================================

    // Halaman A: Verifikasi Surat Baru Masuk (status = dikirim)
    public function pageVerifikasi(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->where('status', 'dikirim');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $applications = $query->latest()->paginate(10);
        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.verifikasi', compact('applications', 'letterTypes'));
    }

    // Halaman B: Antrean Pengerjaan (status = diverifikasi)
    public function pageAntrean(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->where('status', 'diverifikasi');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $applications = $query->latest()->paginate(10);
        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.antrean', compact('applications', 'letterTypes'));
    }

    // Halaman C: Sedang Dikerjakan (status = dikerjakan)
    public function pagePengerjaan(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->where('status', 'dikerjakan');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $applications = $query->latest()->paginate(10);
        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.pengerjaan', compact('applications', 'letterTypes'));
    }

    // Halaman D: Selesai Diterbitkan (status = selesai)
    public function pageSelesai(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->where('status', 'selesai');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $applications = $query->latest()->paginate(10);
        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.selesai', compact('applications', 'letterTypes'));
    }

    // Halaman E: Ditolak (status = ditolak)
    public function pageDitolak(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->where('status', 'ditolak');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $applications = $query->latest()->paginate(10);
        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.ditolak', compact('applications', 'letterTypes'));
    }

    // ========================================================
    // AKSI PERUBAHAN STATUS DENGAN MODAL & AUDIT LOG
    // ========================================================

    // 1. Verifikasi (Pindah ke Halaman B)
    public function verifyApplication(Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);

        $application->update(['status' => 'diverifikasi', 'last_follow_up_at' => null]);

        // Catat Audit Log
        ActivityLog::record(
            'Verifikasi Surat',
            "Memverifikasi berkas permohonan {$application->letterType->name} atas nama {$application->user->nama} (#{$application->tracking_code})"
        );

        // Notifikasi ke Mahasiswa
        Notification::create([
            'user_id' => $application->user_id,
            'title'   => 'Berkas Terverifikasi',
            'message' => "Permohonan surat {$application->letterType->name} (#{$application->tracking_code}) Anda telah berhasil diverifikasi oleh petugas TU dan masuk antrean pengerjaan.",
            'url'     => route('user.applications.tracking', $application->tracking_code),
            'is_read' => false,
        ]);

        return redirect()->route('admin.antrean')->with('success', "Surat #{$application->tracking_code} berhasil diverifikasi dan dialihkan ke Antrean Pengerjaan!");
    }

    // 2. Tolak dengan Alasan (Pindah ke Halaman E)
    public function rejectApplication(Request $request, Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);

        $request->validate([
            'alasan' => 'required|string|min:5',
        ]);

        $application->update([
            'status'            => 'ditolak',
            'catatan_admin'     => $request->alasan,
            'last_follow_up_at' => null,
        ]);

        ActivityLog::record(
            'Menolak Surat',
            "Menolak permohonan {$application->letterType->name} atas nama {$application->user->nama} (#{$application->tracking_code}). Alasan: {$request->alasan}"
        );

        Notification::create([
            'user_id' => $application->user_id,
            'title'   => 'Permohonan Ditolak',
            'message' => "Permohonan surat {$application->letterType->name} (#{$application->tracking_code}) ditolak petugas. Alasan: {$request->alasan}",
            'url'     => route('user.applications.tracking', $application->tracking_code),
            'is_read' => false,
        ]);

        return redirect()->route('admin.ditolak')->with('success', "Surat #{$application->tracking_code} telah ditolak dengan alasan yang tercatat.");
    }

    // 3. Kerjakan (Pindah ke Halaman C)
    public function startWorkApplication(Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);

        $application->update(['status' => 'dikerjakan', 'last_follow_up_at' => null]);

        ActivityLog::record(
            'Mengerjakan Surat',
            "Mulai memproses pengerjaan draf surat {$application->letterType->name} (#{$application->tracking_code}) untuk {$application->user->nama}"
        );

        Notification::create([
            'user_id' => $application->user_id,
            'title'   => 'Surat Sedang Dikerjakan',
            'message' => "Petugas TU sedang memproses dan menyusun surat {$application->letterType->name} (#{$application->tracking_code}) Anda.",
            'url'     => route('user.applications.tracking', $application->tracking_code),
            'is_read' => false,
        ]);

        return redirect()->route('admin.pengerjaan')->with('success', "Surat #{$application->tracking_code} sedang diproses dalam mode pengerjaan!");
    }

    // 4. Selesaikan Surat (Upload PDF & Terbitkan ke Halaman D)
    public function completeApplication(Request $request, Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);

        $request->validate([
            'completed_file' => 'required|file|mimes:pdf|max:5120',
            'catatan_admin'  => 'nullable|string',
        ]);

        $path = $request->file('completed_file')->store('private/completed_letters');
        $fileContent = Storage::get($path);

        $application->update([
            'status'                => 'selesai',
            'completed_letter_path' => $path,
            'verification_hash'     => hash('sha256', $fileContent),
            'catatan_admin'         => $request->catatan_admin,
            'last_follow_up_at'     => null,
        ]);

        ActivityLog::record(
            'Menerbitkan Surat',
            "Menerbitkan surat resmi {$application->letterType->name} (#{$application->tracking_code}) untuk {$application->user->nama}"
        );

        Notification::create([
            'user_id' => $application->user_id,
            'title'   => 'Surat Selesai & Diterbitkan!',
            'message' => "Surat resmi {$application->letterType->name} (#{$application->tracking_code}) telah selesai diterbitkan dan siap diunduh.",
            'url'     => route('user.applications.tracking', $application->tracking_code),
            'is_read' => false,
        ]);

        return redirect()->route('admin.selesai')->with('success', "Surat resmi #{$application->tracking_code} berhasil diterbitkan dan diarsipkan ke Selesai!");
    }

    // Update Status Manual dari Halaman Detail Permohonan
    public function updateStatus(Request $request, Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) {
            abort(403);
        }

        $request->validate([
            'status'         => 'required|in:diverifikasi,dikerjakan,selesai,ditolak',
            'catatan_admin'  => 'nullable|string',
            'completed_file' => 'required_if:status,selesai|nullable|file|mimes:pdf|max:5120',
        ]);

        $application->status = $request->status;
        $application->last_follow_up_at = null;
        $application->catatan_admin = $request->catatan_admin;

        // Jika status diubah jadi Selesai dan mengunggah surat resmi PDF
        if ($request->status === 'selesai' && $request->hasFile('completed_file')) {
            $path = $request->file('completed_file')->store('private/completed_letters');
            $application->completed_letter_path = $path;
            
            $fileContent = Storage::get($path);
            $application->verification_hash = hash('sha256', $fileContent);

            ActivityLog::record(
                'Menerbitkan Surat',
                "Menerbitkan surat resmi {$application->letterType->name} (#{$application->tracking_code}) untuk {$application->user->nama}"
            );

            Notification::create([
                'user_id' => $application->user_id,
                'title'   => 'Surat Selesai & Diterbitkan!',
                'message' => "Permohonan {$application->letterType->name} (#{$application->tracking_code}) telah selesai diproses dan diterbitkan.",
                'url'     => route('user.applications.tracking', $application->tracking_code),
                'is_read' => false,
            ]);
        }

        // Jika status diubah jadi Ditolak
        if ($request->status === 'ditolak') {
            ActivityLog::record(
                'Menolak Surat',
                "Menolak permohonan {$application->letterType->name} (#{$application->tracking_code}). Alasan: " . ($request->catatan_admin ?? 'Berkas tidak memenuhi syarat.')
            );

            Notification::create([
                'user_id' => $application->user_id,
                'title'   => 'Permohonan Surat Ditolak',
                'message' => "Permohonan {$application->letterType->name} (#{$application->tracking_code}) ditolak petugas. Alasan: " . ($request->catatan_admin ?? 'Berkas tidak memenuhi syarat.'),
                'url'     => route('user.applications.tracking', $application->tracking_code),
                'is_read' => false,
            ]);
        }

        if ($request->status === 'diverifikasi') {
            ActivityLog::record('Verifikasi Surat', "Memverifikasi surat #{$application->tracking_code}");
        } elseif ($request->status === 'dikerjakan') {
            ActivityLog::record('Mengerjakan Surat', "Mulai mengerjakan surat #{$application->tracking_code}");
        }

        $application->save();

        return back()->with('success', 'Status permohonan surat berhasil diperbarui!');
    }

    // ========================================================
    // PERMOHONAN SURAT (SEMUA & FOLLOW UP NAIK KE ATAS)
    // ========================================================
    public function index(Request $request)
    {
        $serviceId = Auth::user()->service_id;
        $query = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        // Syarat: Jika ada yang di-follow up, permohonan akan naik ke atas!
        $applications = $query->orderByRaw("CASE WHEN last_follow_up_at IS NOT NULL THEN 0 ELSE 1 END")
            ->orderByDesc('last_follow_up_at')
            ->orderByDesc('created_at')
            ->paginate(10);

        $letterTypes = LetterType::where('service_id', $serviceId)->get();

        return view('admin.applications.index', compact('applications', 'letterTypes'));
    }

    public function show(Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);

        // Hilangkan tanda Follow-Up Aktif begitu petugas membuka detail surat
        if ($application->last_follow_up_at) {
            $application->update(['last_follow_up_at' => null]);
        }

        $application->load(['user', 'letterType', 'service']);
        return view('admin.applications.show', compact('application'));
    }

    public function downloadAttachment(Application $application, $key)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);
        $attachments = $application->file_attachments ?? [];
        if (!isset($attachments[$key]) || !Storage::exists($attachments[$key])) {
            return back()->with('error', 'Berkas lampiran tidak ditemukan.');
        }
        return Storage::download($attachments[$key]);
    }

    public function previewLetter(Application $application)
    {
        if ($application->service_id !== Auth::user()->service_id || $application->status !== 'selesai') abort(403);
        if (!$application->completed_letter_path || !Storage::exists($application->completed_letter_path)) abort(404);
        return response()->file(Storage::path($application->completed_letter_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
        ]);
    }
    
    public function exportExcel(Request $request)
    {
        $selectedIds = $request->filled('selected_ids') ? explode(',', $request->selected_ids) : null;
        
        ActivityLog::record('Ekspor Data Excel', 'Mengunduh rekap permohonan surat dalam format Excel');

        return Excel::download(
            new ApplicationsExport($request->status, $request->start_date, $request->end_date, $selectedIds),
            'Rekap_Permohonan_' . Auth::user()->service->slug . '_' . date('Ymd_His') . '.xlsx'
        );
    }

    // Preview Lampiran Mahasiswa (PDF / JPG / PNG)
    public function previewAttachment(Application $application, $key)
    {
        if ($application->service_id !== Auth::user()->service_id) abort(403);
        $attachments = $application->file_attachments ?? [];
        if (!isset($attachments[$key]) || !Storage::exists($attachments[$key])) {
            abort(404, 'Berkas lampiran tidak ditemukan.');
        }

        $path = Storage::path($attachments[$key]);
        $mime = Storage::mimeType($attachments[$key]) ?: mime_content_type($path);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline',
        ]);
    }

        // ========================================================
    // NOTIFIKASI ADMIN
    // ========================================================
    public function notificationsIndex()
    {
        // Panggil langsung dari model Notification agar type-safe & tidak error
        $notifications = Notification::where('user_id', Auth::id())->latest()->paginate(15);
        return view('admin.notifikasi', compact('notifications'));
    }

    public function openNotification(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) abort(403);

        $target = $notification->url
            ? (parse_url($notification->url, PHP_URL_PATH) ?: route('admin.dashboard'))
            : route('admin.dashboard');

        $notification->delete();

        return redirect($target);
    }
    
    public function destroyNotification(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) abort(403);
        $notification->delete();
        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    public function destroyAllNotifications()
    {
        // Panggil langsung dari model Notification
        Notification::where('user_id', Auth::id())->delete();
        return back()->with('success', 'Semua notifikasi telah dibersihkan.');
    }

    // ========================================================
    // LOG AKTIVITAS ADMIN
    // ========================================================
    public function activityLogsIndex()
    {
        $logs = ActivityLog::where('user_id', Auth::id())->latest()->paginate(20);
        return view('admin.log-aktivitas', compact('logs'));
    }

    // ========================================================
    // PROFIL & UBAH SANDI AKUN
    // ========================================================
    public function profileIndex()
    {
        $admin = User::with('service')->findOrFail(Auth::id());
        return view('admin.profil', compact('admin'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        // Method update kini terbaca penuh oleh model User
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::record('Ubah Kata Sandi', 'Memperbarui kata sandi akun admin staf');

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}