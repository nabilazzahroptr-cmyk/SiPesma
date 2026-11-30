<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\LetterType;
use App\Models\Application;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_mahasiswa'   => User::where('role', 'user')->count(),
            'total_admin'       => User::where('role', 'admin')->count(),
            'total_layanan'     => Service::count(),
            'total_jenis_surat' => LetterType::count(),
            'total_surat'       => Application::where('status', '!=', 'draf')->count(),
            'surat_selesai'     => Application::where('status', 'selesai')->count(),
        ];

        $services = Service::with('admins')
            ->withCount([
                'letterTypes',
                'applications as diproses_count' => function ($query) {
                    $query->whereIn('status', ['dikirim', 'diverifikasi', 'dikerjakan']);
                },
                'applications as selesai_count' => function ($query) {
                    $query->where('status', 'selesai');
                },
            ])
            ->latest()
            ->get();

        $announcementText = SystemSetting::getValue(
            'announcement_text',
            'Periode Pengajuan Surat Semester Genap 2024/2025 Aktif hingga 15 Maret 2025'
        );
        $announcementActive = SystemSetting::getValue('announcement_active', '1') === '1';

        return view('superadmin.dashboard', compact(
            'stats',
            'services',
            'announcementText',
            'announcementActive'
        ));
    }

    public function updateAnnouncement(Request $request)
    {
        $request->validate([
            'announcement_text' => 'required|string|max:255',
        ]);

        SystemSetting::setValue('announcement_text', trim($request->announcement_text));
        SystemSetting::setValue('announcement_active', $request->boolean('announcement_active') ? '1' : '0');

        return back()->with('success', 'Pengumuman pada beranda mahasiswa berhasil diperbarui.');
    }
}