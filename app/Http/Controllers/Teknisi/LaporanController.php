<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Controller;
use App\Models\HistoryLaporan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // urutan prioritas: tinggi dulu, lalu sedang, lalu rendah
    const URUT_PRIORITAS = "CASE prioritas WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END";

    // Dashboard: slot terpakai, jumlah laporan per status, dan tugas aktif
    public function dashboard()
    {
        $idTeknisi = Auth::id();

        // jumlah laporan milik teknisi ini per status, mis. [2 => 1, 4 => 3]
        $jumlahPerStatus = Laporan::where('id_teknisi', $idTeknisi)
            ->selectRaw('id_status, count(*) as jumlah')
            ->groupBy('id_status')
            ->pluck('jumlah', 'id_status');

        return view('teknisi.pages.dashboard', [
            'jumlahPerStatus' => $jumlahPerStatus,
            'slotTerpakai' => ($jumlahPerStatus[2] ?? 0) + ($jumlahPerStatus[3] ?? 0),
            'maksTugas' => AdminLaporanController::MAKS_TUGAS_AKTIF,
            'tugasAktif' => $this->queryTugasAktif()->get(),
        ]);
    }

    // Daftar tugas: hanya laporan milik teknisi ini yang Ditugaskan/Diproses (BR-02)
    public function index()
    {
        return view('teknisi.pages.laporan', [
            'laporan' => $this->queryTugasAktif()->get(),
        ]);
    }

    // Detail satu laporan. Laporan milik teknisi lain tidak bisa dibuka (404).
    public function detail(int $id_laporan)
    {
        $laporan = Laporan::with([
            'ruangan.gedung',
            'barang',
            'kategori',
            'user',
            'statusLaporan',
            'foto',
            'history' => fn ($query) => $query->with(['statusLaporan', 'userPengubah'])->oldest(),
        ])
            ->where('id_teknisi', Auth::id())
            ->findOrFail($id_laporan);

        // waktu Mulai Perbaikan = riwayat terakhir dengan status Diproses
        $waktuMulai = $laporan->history->where('id_status', 3)->last()?->created_at;

        return view('teknisi.pages.detail-laporan', [
            'laporan' => $laporan,
            'waktuMulai' => $waktuMulai,
        ]);
    }

    // Mulai Perbaikan: Ditugaskan → Diproses. Waktu di riwayat ini menjadi
    // titik awal lama pengerjaan (dipakai di statistik kinerja teknisi).
    public function mulai(int $id_laporan)
    {
        $galat = DB::transaction(function () use ($id_laporan) {
            // dikunci supaya tombol yang ditekan dua kali tidak membuat riwayat ganda
            $laporan = Laporan::where('id_teknisi', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id_laporan);

            if ($laporan->id_status != 2) {
                return "Laporan {$laporan->nomor_tiket} tidak berstatus Ditugaskan, perbaikan tidak bisa dimulai.";
            }

            $laporan->update(['id_status' => 3]); // Diproses

            HistoryLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user_pengubah' => Auth::id(),
                'id_status' => 3,
                'catatan' => 'Mulai perbaikan.',
            ]);

            return null;
        });

        if ($galat) {
            return back()->with('error', $galat);
        }

        return redirect()
            ->route('teknisi.detail-laporan', $id_laporan)
            ->with('success', 'Perbaikan dimulai. Unggah foto bukti setelah selesai.');
    }

    // tugas aktif teknisi yang login: prioritas tinggi dulu, lalu yang paling lama
    private function queryTugasAktif()
    {
        return Laporan::with(['ruangan', 'barang', 'kategori', 'statusLaporan'])
            ->where('id_teknisi', Auth::id())
            ->whereIn('id_status', [2, 3])
            ->orderByRaw(self::URUT_PRIORITAS)
            ->oldest();
    }
}
