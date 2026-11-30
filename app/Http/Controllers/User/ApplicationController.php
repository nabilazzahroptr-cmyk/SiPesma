<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\LetterType;
use App\Models\Application;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use ZipArchive;

class ApplicationController extends Controller
{
    // Halaman Form Layanan Pengajuan (Gambar 2 & Gambar 5)
    public function showService(Request $request, $slug)
    {
        $service = Service::with('letterTypes')->where('slug', $slug)->firstOrFail();
        $user = Auth::user();

        // Jika membuka draf yang ingin dilanjutkan (Gambar 5)
        $draft = null;
        if ($request->has('draft')) {
            $draft = Application::where('user_id', $user->id)
                ->where('id', $request->draft)
                ->where('status', 'draf')
                ->first();
        }

        return view('user.services.show', compact('service', 'user', 'draft'));
    }

    // Simpan Permohonan Resmi (Kirim) - Validasi Dinamis dari Superadmin
    public function store(Request $request)
    {
        $request->validate([
            'service_id'     => 'required|exists:services,id',
            'letter_type_id' => 'required|exists:letter_types,id',
            'email_tujuan'   => 'nullable|email',
        ]);

        $user = Auth::user();
        $letterType = LetterType::findOrFail($request->letter_type_id);

        $existingDraft = null;
        if ($request->filled('draft_id')) {
            $existingDraft = Application::where('id', $request->draft_id)
                ->where('user_id', $user->id)
                ->first();
        }
        $existingFiles = $existingDraft->file_attachments ?? [];

        // Validasi dinamis berdasarkan switcher Wajib / Opsional dari Superadmin
        $dynamicRules = [];
        $customAttributes = [];

        foreach ($letterType->getEffectiveFormFields() as $field) {
            $key = $field['key'];
            $customAttributes[$key] = $field['label'];
            $dynamicRules[$key] = !empty($field['required']) ? 'required' : 'nullable';
        }

        foreach ($letterType->getEffectiveFileFields() as $fileField) {
            $fKey = $fileField['key'];
            $customAttributes["attachments.{$fKey}"] = "Berkas {$fileField['label']}";
            $alreadyInDraft = !empty($existingFiles[$fKey]);

            if (!empty($fileField['required']) && !$alreadyInDraft) {
                $dynamicRules["attachments.{$fKey}"] = 'required|file|max:5120';
            } else {
                $dynamicRules["attachments.{$fKey}"] = 'nullable|file|max:5120';
            }
        }

        if (!empty($dynamicRules)) {
            $request->validate($dynamicRules, [
                'required' => 'Kolom :attribute wajib diisi / dilampirkan.',
                'max'      => 'Ukuran :attribute maksimal 5MB.',
            ], $customAttributes);
        }

        // Unggah berkas lampiran
        $uploadedFiles = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $key => $file) {
                if ($file->isValid()) {
                    $uploadedFiles[$key] = $file->store('private/attachments/' . $user->id);
                }
            }
        }

        // Jika berasal dari draf sebelumnya
        if ($existingDraft) {
            $uploadedFiles = array_merge($existingFiles, $uploadedFiles);

            $existingDraft->update([
                'service_id'       => $request->service_id,
                'letter_type_id'   => $request->letter_type_id,
                'tracking_code'    => 'REQ-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'status'           => 'dikirim',
                'email_tujuan'     => $request->email_tujuan ?? $user->email_kampus,
                'form_data'        => $request->except(['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'attachments', 'draft_id']),
                'file_attachments' => $uploadedFiles,
            ]);

            return redirect()->route('user.applications.tracking', $existingDraft->tracking_code)
                ->with('success', 'Permohonan surat berhasil dikirim! Silakan pantau status pengerjaannya.');
        }

        // Buat permohonan baru
        $trackingCode = 'REQ-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $application = Application::create([
            'user_id'          => $user->id,
            'service_id'       => $request->service_id,
            'letter_type_id'   => $request->letter_type_id,
            'tracking_code'    => $trackingCode,
            'status'           => 'dikirim',
            'email_tujuan'     => $request->email_tujuan ?? $user->email_kampus,
            'form_data'        => $request->except(['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'attachments', 'draft_id']),
            'file_attachments' => $uploadedFiles,
        ]);

        return redirect()->route('user.applications.tracking', $application->tracking_code)
            ->with('success', 'Permohonan surat berhasil dikirim! Silakan pantau tahapan pengerjaan di sini.');
    }

    // Simpan Form ke Halaman Draf (Gambar 4 & 5)
    public function saveDraft(Request $request)
    {
        $request->validate([
            'service_id'     => 'required|exists:services,id',
            'letter_type_id' => 'required|exists:letter_types,id',
        ]);

        $user = Auth::user();

        // Simpan lampiran berkas yang sempat diunggah
        $uploadedFiles = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $key => $file) {
                if ($file->isValid()) {
                    $uploadedFiles[$key] = $file->store('private/attachments/' . $user->id);
                }
            }
        }

        if ($request->filled('draft_id')) {
            $draft = Application::where('id', $request->draft_id)
                ->where('user_id', $user->id)
                ->first();

            if ($draft) {
                $existingFiles = $draft->file_attachments ?? [];
                $draft->update([
                    'service_id'       => $request->service_id,
                    'letter_type_id'   => $request->letter_type_id,
                    'form_data'        => $request->except(['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'attachments', 'draft_id']),
                    'file_attachments' => array_merge($existingFiles, $uploadedFiles),
                ]);

                return redirect()->route('user.drafts.index')
                    ->with('success', 'Perubahan draf pengajuan berhasil disimpan!');
            }
        }

        $draftCode = 'DRAFT-SIPESMA-' . date('Y') . '/' . sprintf('%04d', rand(100, 9999));

        Application::create([
            'user_id'          => $user->id,
            'service_id'       => $request->service_id,
            'letter_type_id'   => $request->letter_type_id,
            'tracking_code'    => $draftCode,
            'status'           => 'draf',
            'email_tujuan'     => $request->email_tujuan ?? $user->email_kampus,
            'form_data'        => $request->except(['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'attachments', 'draft_id']),
            'file_attachments' => $uploadedFiles,
        ]);

        return redirect()->route('user.drafts.index')
            ->with('success', 'Formulir pengajuan berhasil disimpan ke dalam Draf!');
    }

    // Halaman List Draf (Gambar 4)
    public function draftsIndex(Request $request)
    {
        $query = Application::with(['letterType', 'service'])
            ->where('user_id', Auth::id())
            ->where('status', 'draf');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('tracking_code', 'like', "%{$q}%")
                  ->orWhereHas('letterType', function ($sub) use ($q) {
                      $sub->where('name', 'like', "%{$q}%");
                  });
            });
        }

        if ($request->filled('category')) {
            $query->where('service_id', $request->category);
        }

        $drafts = $query->latest('updated_at')->paginate(10);
        $services = Service::all();

        return view('user.drafts.index', compact('drafts', 'services'));
    }

    // Hapus Draf
    public function destroyDraft(Application $application)
    {
        if ($application->user_id !== Auth::id() || $application->status !== 'draf') {
            abort(403);
        }

        $application->delete();
        return redirect()->route('user.drafts.index')->with('success', 'Draf permohonan berhasil dihapus.');
    }

       // Halaman Detail Permohonan (Progress Stepper)
        public function showTracking($tracking_code)
        {
            $application = Application::with(['letterType', 'service', 'user'])
                ->where('tracking_code', $tracking_code)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Hitung selisih hari dalam bilangan bulat (integer)
            $daysPassed = (int) floor($application->created_at->diffInDays(Carbon::now()));

            // Tombol follow up hanya aktif jika belum pernah diklik ATAU sudah lewat 2 hari (48 jam)
            $canFollowUp = (!$application->last_follow_up_at || $application->last_follow_up_at->addDays(2)->isPast()) 
                            && in_array($application->status, ['dikirim', 'diverifikasi', 'dikerjakan']);

            // Sisa jam jika masih dalam masa tunggu 2 hari
            $hoursLeft = 0;
            if ($application->last_follow_up_at && $application->last_follow_up_at->addDays(2)->isFuture()) {
                $hoursLeft = Carbon::now()->diffInHours($application->last_follow_up_at->addDays(2));
            }

            return view('user.applications.show', compact('application', 'canFollowUp', 'daysPassed', 'hoursLeft'));
        }

        // Fitur Follow-up Admin (Aturan: 1x per 2 Hari + Notifikasi ke Admin)
        public function followUp(Application $application)
        {
            if ($application->user_id !== Auth::id()) abort(403);

            // Validasi Cooldown 2 Hari
            if ($application->last_follow_up_at && $application->last_follow_up_at->addDays(2)->isFuture()) {
                $hoursLeft = Carbon::now()->diffInHours($application->last_follow_up_at->addDays(2));
                return back()->with('error', "Follow-up hanya dapat dikirim setiap 2 hari sekali. Harap menunggu {$hoursLeft} jam lagi.");
            }

            $application->last_follow_up_at = Carbon::now();
            $application->save();

            // Kirim notifikasi lonceng ke seluruh Admin di divisi terkait
            $admins = User::where('role', 'admin')->where('service_id', $application->service_id)->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title'   => 'Pengingat Follow-Up Mahasiswa',
                    'message' => "Mahasiswa " . Auth::user()->nama . " mem-follow up permohonan surat {$application->letterType->name} (#{$application->tracking_code}).",
                    'url'     => route('admin.applications.show', $application->id),
                    'is_read' => false,
                ]);
            }

            return back()->with('success', 'Surat berhasil di-follow up ke petugas admin!');
        }

    // Halaman Riwayat Pengajuan Surat (Gambar 3)
    public function history(Request $request)
    {
        $userId = Auth::id();
        $statusFilter = $request->get('tab', 'semua');

        $query = Application::with(['letterType', 'service'])
            ->where('user_id', $userId)
            ->where('status', '!=', 'draf');

        // Filter Tab (Semua, Diproses, Ditolak, Selesai)
        if ($statusFilter === 'diproses') {
            $query->whereIn('status', ['dikirim', 'diverifikasi', 'dikerjakan']);
        } elseif ($statusFilter === 'ditolak') {
            $query->where('status', 'ditolak');
        } elseif ($statusFilter === 'selesai') {
            $query->where('status', 'selesai');
        }

        // Pencarian Nama Surat atau Kode Lacak (REQ-...)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('tracking_code', 'like', "%{$q}%")
                    ->orWhereHas('letterType', function ($l) use ($q) {
                        $l->where('name', 'like', "%{$q}%");
                    });
            });
        }

        // Filter Kategori (Layanan)
        if ($request->filled('category')) {
            $query->where('service_id', $request->category);
        }

        // Filter Tanggal / Bulan
        if ($request->filled('month_year')) {
            $date = Carbon::parse($request->month_year);
            $query->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year);
        }

        $applications = $query->latest()->paginate(10);
        $services = Service::all();

        // Hitung badge tab
        $countSemua = Application::where('user_id', $userId)->where('status', '!=', 'draf')->count();
        $countDiproses = Application::where('user_id', $userId)->whereIn('status', ['dikirim', 'diverifikasi', 'dikerjakan'])->count();
        $countDitolak = Application::where('user_id', $userId)->where('status', 'ditolak')->count();
        $countSelesai = Application::where('user_id', $userId)->where('status', 'selesai')->count();

        return view('user.history', compact('applications', 'services', 'statusFilter', 'countSemua', 'countDiproses', 'countDitolak', 'countSelesai'));
    }

            // Helper untuk mencari lokasi fisik file di semua kemungkinan direktori storage
    private function getApplicationFilePath($storedPath)
    {
        if (empty($storedPath)) {
            return null;
        }

        if (file_exists($storedPath) && is_file($storedPath)) {
            return $storedPath;
        }

        $clean = ltrim(str_replace('\\', '/', $storedPath), '/');

        $candidates = [
            storage_path('app/private/private/' . $clean),
            storage_path('app/private/' . $clean),
            Storage::disk('local')->path($clean),
            storage_path('app/' . $clean),
            storage_path('app/public/' . $clean),
            storage_path('app/private/' . preg_replace('#^private/#', '', $clean)),
            storage_path('app/private/private/' . preg_replace('#^private/#', '', $clean)),
        ];

        foreach ($candidates as $candidate) {
            if (file_exists($candidate) && is_file($candidate)) {
                return realpath($candidate);
            }
        }

        return null;
    }

    // Preview Surat PDF Resmi Inline di Modal (Tampil di Iframe)
    public function previewCompletedLetter(Application $application)
    {
        if ($application->user_id !== Auth::id()) {
            abort(403, 'Akses Ditolak.');
        }

        // Cari lokasi file fisik surat resmi
        $fullPath = $this->getApplicationFilePath($application->completed_letter_path);

        // Jika berkas fisik tidak ditemukan di server
        if (!$fullPath) {
            return response(
                '<div style="font-family:sans-serif;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100vh;background:#f8f9fa;color:#475569;text-align:center;padding:24px;">' .
                '<svg style="width:48px;height:48px;color:#94a3b8;margin-bottom:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>' .
                '<h3 style="margin:0 0 6px;font-size:16px;font-weight:700;color:#1e293b;">Dokumen PDF Belum Tersedia</h3>' .
                '<p style="margin:0;font-size:13px;color:#64748b;">Berkas surat resmi untuk permohonan ini belum diunggah atau tidak ditemukan di penyimpanan server.</p>' .
                '</div>',
                200,
                ['Content-Type' => 'text/html']
            );
        }

        $mimeType = mime_content_type($fullPath) ?: 'application/pdf';

        return response()->file($fullPath, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="Surat_' . $application->tracking_code . '.pdf"',
            'Cache-Control'       => 'no-cache, private',
        ]);
    }

    // Unduh Surat PDF Resmi Satuan
    public function downloadCompletedLetter(Application $application)
    {
        if ($application->user_id !== Auth::id() || $application->status !== 'selesai') {
            abort(403);
        }

        if (!$application->completed_letter_path || !Storage::exists($application->completed_letter_path)) {
            return back()->with('error', 'Dokumen surat resmi belum tersedia di server.');
        }

        return Storage::download($application->completed_letter_path, 'Surat_' . $application->letterType->slug . '_' . $application->tracking_code . '.pdf');
    }

        // Unduh Surat Selesai dalam Format ZIP (Mendukung seleksi checkbox atau semua)
    public function downloadAllZip(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Ekstensi PHP ZipArchive
        if (!class_exists('ZipArchive')) {
            return back()->with('error', 'Ekstensi PHP ZipArchive belum aktif! Buka E:\xampp\php\php.ini, cari ";extension=zip", hapus tanda titik koma (;) menjadi "extension=zip", lalu restart server Anda.');
        }

        $query = Application::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->whereNotNull('completed_letter_path');

        // 2. Filter hanya ID yang dicentang oleh mahasiswa
        if ($request->filled('selected_ids')) {
            $ids = is_array($request->selected_ids) 
                ? $request->selected_ids 
                : explode(',', $request->selected_ids);
            
            $query->whereIn('id', $ids);
        }

        $completedLetters = $query->get();

        if ($completedLetters->count() < 2 && $request->filled('selected_ids')) {
            return back()->with('error', 'Silakan pilih minimal 2 surat berstatus selesai untuk diunduh.');
        }

        if ($completedLetters->isEmpty()) {
            return back()->with('error', 'Belum ada berkas surat berstatus selesai yang dapat diunduh.');
        }

        // 3. Buat File ZIP
        $zip = new ZipArchive;
        $fileName = 'SIPESMA_Surat_Terpilih_' . $user->nim . '_' . date('Ymd_His') . '.zip';
        $tempPath = storage_path('app/' . $fileName);

        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $filesAdded = 0;
            foreach ($completedLetters as $letter) {
                if ($letter->completed_letter_path && Storage::exists($letter->completed_letter_path)) {
                    $fileContent = Storage::get($letter->completed_letter_path);
                    $cleanLetterName = preg_replace('/[^\w\-\.]/', '_', $letter->letterType->name);
                    $innerName = $cleanLetterName . '_' . $letter->tracking_code . '.pdf';
                    $zip->addFromString($innerName, $fileContent);
                    $filesAdded++;
                }
            }
            $zip->close();

            if ($filesAdded > 0 && file_exists($tempPath)) {
                return response()->download($tempPath, $fileName, [
                    'Content-Type' => 'application/zip',
                ])->deleteFileAfterSend(true);
            }
        }

        return back()->with('error', 'Gagal memproses pembuatan file ZIP berkas surat.');
    }
}