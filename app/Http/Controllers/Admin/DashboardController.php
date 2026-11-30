<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $serviceId = Auth::user()->service_id;

        // Statistik 5 Alur
        $stats = [
            'masuk'        => Application::where('service_id', $serviceId)->where('status', 'dikirim')->count(),
            'diverifikasi' => Application::where('service_id', $serviceId)->where('status', 'diverifikasi')->count(),
            'dikerjakan'   => Application::where('service_id', $serviceId)->where('status', 'dikerjakan')->count(),
            'selesai'      => Application::where('service_id', $serviceId)->where('status', 'selesai')->count(),
            'ditolak'      => Application::where('service_id', $serviceId)->where('status', 'ditolak')->count(),
        ];

        // 5 Permohonan Prioritas (Follow-Up diutamakan paling atas)
        $priorityApplications = Application::with(['user', 'letterType'])
            ->where('service_id', $serviceId)
            ->whereIn('status', ['dikirim', 'diverifikasi', 'dikerjakan'])
            ->orderByRaw("CASE WHEN last_follow_up_at IS NOT NULL THEN 0 ELSE 1 END")
            ->orderByDesc('last_follow_up_at')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'priorityApplications'));
    }
}