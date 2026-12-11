<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Menampilkan notifikasi milik pengguna yang login.
     */
    public function index(Request $request)
    {
        $notifikasi = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        $role = $request->user()->role;

        if (in_array($role, ['Masyarakat', 'Petugas'])) {
            return view('notifications.frontend', compact('notifikasi'));
        }

        return view('notifications.backend', compact('notifikasi'));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function tandaiDibaca(Request $request, string $id)
    {
        $notifikasi = $request->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notifikasi->markAsRead();

        return redirect()->route('notifications.index');
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function tandaiSemuaDibaca(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}