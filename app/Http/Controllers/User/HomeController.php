<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil surat mahasiswa yang SEDANG BERJALAN (belum selesai & belum ditolak)
        $runningApplications = Application::with(['letterType', 'service'])
            ->where('user_id', $userId)
            ->whereIn('status', ['dikirim', 'diverifikasi', 'dikerjakan'])
            ->latest()
            ->get();

        return view('user.home', compact('runningApplications'));
    }
}