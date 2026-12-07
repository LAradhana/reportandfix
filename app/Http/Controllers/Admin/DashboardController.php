<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;

class DashboardController extends Controller
{
    // Ringkasan: hal yang perlu ditindaklanjuti, jumlah per status, laporan terbaru,
    // ketersediaan teknisi, dan laporan selesai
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
                $laporan->waktu_mulai = $laporan->waktuMulai();
                $laporan->waktu_selesai = $laporan->waktuSelesai();
                // lama dalam hari, mis. 0.3 (sekitar 7 jam) atau 2.0
                $laporan->lama_menit = $laporan->lamaPengerjaanMenit();
                $laporan->lama_hari = $laporan->lama_menit !== null ? round($laporan->lama_menit / (60 * 24), 1) : null;

                return $laporan;
            })
            ->sortByDesc('waktu_selesai');

        // rata-rata lama pengerjaan (hari) dari laporan selesai yang punya waktu mulai
        $menitSelesai = $laporanSelesai->pluck('lama_menit')->filter(fn ($menit) => $menit !== null);
        $rataLamaHari = $menitSelesai->isNotEmpty() ? round($menitSelesai->avg() / (60 * 24), 1) : null;

        // Ketersediaan teknisi: jumlah tugas aktif (Ditugaskan/Diproses) dibanding batas BR-04
        $teknisi = User::where('role', 'teknisi')
            ->withCount('tugasAktif')
            ->orderBy('nama_user')
            ->get();

        // sapaan sesuai jam (zona waktu aplikasi, WITA)
        $jam = now()->hour;
        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('admin.pages.dashboard', [
            'status' => StatusLaporan::orderBy('id_status')->get(),
            'jumlahPerStatus' => $jumlahPerStatus,
            'totalLaporan' => $jumlahPerStatus->sum(),
            'laporanSelesai' => $laporanSelesai,
            'rataLamaHari' => $rataLamaHari,
            'teknisi' => $teknisi,
            'maksTugas' => LaporanController::MAKS_TUGAS_AKTIF,
            'sapaan' => $sapaan,
            'laporanTerbaru' => Laporan::with(['ruangan', 'barang', 'user', 'statusLaporan'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
