<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\StatusLaporan;

class DashboardController extends Controller
{
    // Ringkasan: jumlah laporan per status + laporan terbaru
    public function index()
    {
        // [id_status => jumlah laporan], mis. [1 => 3, 4 => 1]
        $jumlahPerStatus = Laporan::selectRaw('id_status, count(*) as jumlah')
            ->groupBy('id_status')
            ->pluck('jumlah', 'id_status');

        // Laporan Selesai: teknisi dan lama pengerjaan.
        // Waktu mulai & selesai diambil dari riwayat status (Diproses = Mulai Perbaikan, Selesai).
        $laporanSelesai = Laporan::with([
            'ruangan',
            'barang',
            'teknisi',
            'history' => fn ($query) => $query->whereIn('id_status', [3, 4])->oldest(),
        ])
            ->where('id_status', 4)
            ->get()
            ->map(function ($laporan) {
                $laporan->waktu_mulai = $laporan->history->where('id_status', 3)->last()?->created_at;
                $laporan->waktu_selesai = $laporan->history->where('id_status', 4)->last()?->created_at;
                // lama dalam hari, mis. 0.3 (sekitar 7 jam) atau 2.0
                $laporan->lama_hari = $laporan->waktu_mulai && $laporan->waktu_selesai
                    ? round($laporan->waktu_mulai->diffInMinutes($laporan->waktu_selesai) / (60 * 24), 1)
                    : null;

                return $laporan;
            })
            ->sortByDesc('waktu_selesai');

        return view('admin.pages.dashboard', [
            'status' => StatusLaporan::orderBy('id_status')->get(),
            'jumlahPerStatus' => $jumlahPerStatus,
            'totalLaporan' => $jumlahPerStatus->sum(),
            'laporanSelesai' => $laporanSelesai,
            'laporanTerbaru' => Laporan::with(['ruangan', 'barang', 'user', 'statusLaporan'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
