<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Daftar semua laporan + pencarian dan filter kategori/status
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $filterKategori = $request->query('kategori');
        $filterStatus = $request->query('status');

        $laporan = Laporan::with(['ruangan', 'barang', 'kategori', 'user', 'statusLaporan'])
            // cari di nomor tiket, nama barang, kode ruangan, atau nama pelapor
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nomor_tiket', 'like', "%{$cari}%")
                        ->orWhereHas('barang', fn ($q) => $q->where('nama_barang', 'like', "%{$cari}%"))
                        ->orWhereHas('ruangan', fn ($q) => $q->where('kode_ruangan', 'like', "%{$cari}%"))
                        ->orWhereHas('user', fn ($q) => $q->where('nama_user', 'like', "%{$cari}%"));
                });
            })
            ->when($filterKategori, fn ($query) => $query->where('id_kategori', $filterKategori))
            ->when($filterStatus, fn ($query) => $query->where('id_status', $filterStatus))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.laporan.index', [
            'laporan' => $laporan,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'status' => StatusLaporan::orderBy('id_status')->get(),
            'cari' => $cari,
            'filterKategori' => $filterKategori,
            'filterStatus' => $filterStatus,
        ]);
    }

    // Detail satu laporan: data laporan, foto, dan riwayat status
    public function show($id_laporan)
    {
        $laporan = Laporan::with([
            'ruangan.gedung',
            'barang',
            'kategori',
            'user',
            'teknisi',
            'statusLaporan',
            'foto',
            'history' => fn ($query) => $query->with(['statusLaporan', 'userPengubah'])->oldest(),
        ])->findOrFail($id_laporan);

        return view('admin.pages.laporan.show', [
            'laporan' => $laporan,
        ]);
    }
}
