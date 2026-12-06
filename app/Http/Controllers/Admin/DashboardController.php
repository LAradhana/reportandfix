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

        return view('admin.pages.dashboard', [
            'status' => StatusLaporan::orderBy('id_status')->get(),
            'jumlahPerStatus' => $jumlahPerStatus,
            'totalLaporan' => $jumlahPerStatus->sum(),
            'laporanTerbaru' => Laporan::with(['ruangan', 'barang', 'user', 'statusLaporan'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
