<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    // Laporan Masuk: laporan yang belum diteruskan (status Dilaporkan),
    // yang paling lama menunggu ada di atas
    public function masuk()
    {
        $laporan = Laporan::with(['ruangan', 'barang', 'kategori', 'user'])
            ->where('id_status', 1)
            ->oldest()
            ->get();

        return view('admin.pages.laporan.masuk', [
            'laporan' => $laporan,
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

        // bantu cek laporan ganda: laporan aktif lain untuk barang yang sama
        $laporanLainAktif = $laporan->id_barang
            ? Laporan::where('id_barang', $laporan->id_barang)
                ->where('id_laporan', '!=', $laporan->id_laporan)
                ->whereIn('id_status', [1, 2, 3]) // Dilaporkan, Ditugaskan, Diproses
                ->get(['id_laporan', 'nomor_tiket'])
            : collect();

        return view('admin.pages.laporan.show', [
            'laporan' => $laporan,
            'laporanLainAktif' => $laporanLainAktif,
        ]);
    }

    // Menyimpan hasil pemeriksaan manual. Hanya untuk laporan yang belum
    // diteruskan (Dilaporkan); status tidak berubah, tolak/tugaskan dilakukan sesudahnya.
    public function periksa(Request $request, $id_laporan)
    {
        $laporan = Laporan::findOrFail($id_laporan);

        if ($laporan->id_status != 1) {
            return back()->with('error', "Laporan {$laporan->nomor_tiket} sudah diteruskan, hasil pemeriksaan tidak bisa diubah.");
        }

        $data = $request->validate([
            'kelengkapan_data' => 'required|in:lengkap,tidak_lengkap',
            'hasil_pemeriksaan' => 'required|in:layak,tidak_layak',
            'catatan_pemeriksaan' => 'nullable|string|max:500|required_if_accepted:tampilkan_catatan',
            'tampilkan_catatan' => 'nullable|boolean',
        ], [
            'kelengkapan_data.required' => 'Pilih kelengkapan data.',
            'kelengkapan_data.in' => 'Pilihan kelengkapan data tidak valid.',
            'hasil_pemeriksaan.required' => 'Pilih hasil pemeriksaan.',
            'hasil_pemeriksaan.in' => 'Pilihan hasil pemeriksaan tidak valid.',
            'catatan_pemeriksaan.max' => 'Catatan maksimal 500 karakter.',
            'catatan_pemeriksaan.required_if_accepted' => 'Isi catatan bila ingin ditampilkan ke pelapor.',
        ]);

        // checkbox yang tidak dicentang tidak ikut terkirim → false
        $data['tampilkan_catatan'] = $request->boolean('tampilkan_catatan');

        DB::transaction(function () use ($laporan, $data) {
            $laporan->update($data);

            // dicatat di riwayat supaya terlihat siapa yang memeriksa dan kapan
            // (catatan pemeriksaan sendiri tidak ditulis di sini karena belum tentu boleh dibaca pelapor)
            HistoryLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user_pengubah' => Auth::id(),
                'id_status' => $laporan->id_status,
                'catatan' => 'Diperiksa admin: data '
                    . ($data['kelengkapan_data'] === 'lengkap' ? 'lengkap' : 'tidak lengkap') . ', '
                    . ($data['hasil_pemeriksaan'] === 'layak' ? 'layak diteruskan' : 'tidak layak') . '.',
            ]);
        });

        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', "Hasil pemeriksaan {$laporan->nomor_tiket} disimpan.");
    }
}
