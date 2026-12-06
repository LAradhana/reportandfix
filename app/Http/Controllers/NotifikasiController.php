<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

// Lonceng notifikasi untuk semua peran (memakai notifikasi database bawaan Laravel)
class NotifikasiController extends Controller
{
    // Daftar notifikasi milik akun yang login, terbaru di atas
    public function index()
    {
        $user = Auth::user();

        return view('notifikasi.index', [
            'user' => $user, // dipakai header admin
            'notifikasi' => $user->notifications()->take(50)->get(),
            'jumlahBelumDibaca' => $user->unreadNotifications()->count(),
        ]);
    }

    // Membuka satu notifikasi: tandai sudah dibaca, lalu pindah ke halaman tujuannya.
    // Dicari lewat notifications() milik user, jadi notifikasi akun lain → 404.
    public function buka(string $id)
    {
        $notifikasi = Auth::user()->notifications()->findOrFail($id);

        $notifikasi->markAsRead();

        return redirect($notifikasi->data['url'] ?? route('notifikasi.index'));
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function bacaSemua()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
