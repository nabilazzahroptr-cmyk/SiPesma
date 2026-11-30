<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Tandai notifikasi sudah dibaca dan arahkan ke halaman terkait
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->is_read = true;
        $notification->save();

        $target = $notification->url
            ? (parse_url($notification->url, PHP_URL_PATH) ?: route('user.home'))
            : route('user.home');

        return redirect($target);
    }

    // Tandai semua notifikasi sudah dibaca (AJAX-friendly)
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    // Hapus satu notifikasi (AJAX)
    public function destroySingle(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $notification->delete();

        return response()->json(['success' => true]);
    }

    // Hapus semua notifikasi milik user (AJAX)
    public function destroyAll()
    {
        Notification::where('user_id', Auth::id())->delete();

        return response()->json(['success' => true]);
    }
}