<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Controller;
use App\Mail\LaporanSelesaiMail;
use App\Models\FotoLaporan;
use App\Models\HistoryLaporan;
use App\Models\Laporan;
use App\Models\User;
use App\Notifications\NotifikasiLonceng;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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

    // Riwayat: laporan milik teknisi ini yang sudah Selesai/Tidak Selesai (BR-02), terbaru di atas
    public function riwayat()
    {
        $laporan = Laporan::with(['ruangan', 'barang', 'kategori', 'statusLaporan'])
            ->where('id_teknisi', Auth::id())
            ->whereIn('id_status', [4, 6])
            ->latest('updated_at')
            ->get();

        return view('teknisi.pages.riwayat', [
            'laporan' => $laporan,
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

    // Selesai: teknisi mengunggah foto bukti (wajib) + catatan → laporan Selesai (BR-03).
    // Slot teknisi otomatis terbuka karena slot dihitung dari status Ditugaskan/Diproses.
    public function selesai(Request $request, int $id_laporan)
    {
        $data = $request->validate([
            'foto_bukti' => 'required|image|mimes:jpg,jpeg,png|max:5120', // 5 MB
            'catatan' => 'nullable|string|max:500',
        ], [
            'foto_bukti.required' => 'Foto bukti perbaikan wajib diunggah.',
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto_bukti.max' => 'Ukuran foto maksimal 5 MB.',
            'foto_bukti.uploaded' => 'Foto gagal diunggah, coba lagi (maks. 5 MB).',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $pathFoto = $request->file('foto_bukti')->store('laporan', 'public');

        try {
            $galat = DB::transaction(function () use ($id_laporan, $data, $pathFoto) {
                $laporan = Laporan::where('id_teknisi', Auth::id())
                    ->lockForUpdate()
                    ->findOrFail($id_laporan);

                if ($laporan->id_status != 3) {
                    return "Laporan {$laporan->nomor_tiket} tidak sedang diproses, tidak bisa ditandai selesai.";
                }

                FotoLaporan::create([
                    'id_laporan' => $laporan->id_laporan,
                    'jenis' => 'perbaikan',
                    'path_file' => $pathFoto,
                ]);

                $laporan->update(['id_status' => 4]); // Selesai

                HistoryLaporan::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_user_pengubah' => Auth::id(),
                    'id_status' => 4,
                    'catatan' => 'Selesai diperbaiki.' . (empty($data['catatan']) ? '' : ' ' . $data['catatan']),
                ]);

                return null;
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathFoto); // foto tidak dibiarkan menumpuk bila gagal
            throw $e;
        }

        if ($galat) {
            Storage::disk('public')->delete($pathFoto);

            return back()->with('error', $galat);
        }

        $laporan = Laporan::with(['user', 'teknisi', 'ruangan', 'barang', 'kategori'])->findOrFail($id_laporan);

        // lonceng + email ke pelapor (admin tidak dapat email; cukup terlihat di aplikasi)
        $laporan->user->notify(new NotifikasiLonceng(
            "Laporan {$laporan->nomor_tiket} sudah selesai diperbaiki.",
            route('pelapor.laporan-saya', [], false) . '#laporan-' . $laporan->id_laporan,
        ));

        try {
            Mail::to($laporan->user->email)->send(new LaporanSelesaiMail($laporan, $data['catatan'] ?? null));
        } catch (\Throwable $e) {
            report($e); // email gagal tidak membatalkan status Selesai
        }

        return redirect()
            ->route('teknisi.detail-laporan', $id_laporan)
            ->with('success', "Laporan {$laporan->nomor_tiket} selesai. Terima kasih!");
    }

    // Tidak Selesai: alasan wajib, diberitahukan ke admin dan pelapor lewat lonceng saja (BR-05)
    public function tidakSelesai(Request $request, int $id_laporan)
    {
        $data = $request->validate([
            'alasan' => 'required|string|max:500',
        ], [
            'alasan.required' => 'Alasan tidak selesai wajib diisi.',
            'alasan.max' => 'Alasan maksimal 500 karakter.',
        ]);

        $galat = DB::transaction(function () use ($id_laporan, $data) {
            $laporan = Laporan::where('id_teknisi', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id_laporan);

            if ($laporan->id_status != 3) {
                return "Laporan {$laporan->nomor_tiket} tidak sedang diproses, tidak bisa ditandai tidak selesai.";
            }

            $laporan->update(['id_status' => 6]); // Tidak Selesai

            // alasan disimpan di riwayat; pelapor membacanya di riwayat status laporannya
            HistoryLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user_pengubah' => Auth::id(),
                'id_status' => 6,
                'catatan' => 'Tidak selesai: ' . $data['alasan'],
            ]);

            return null;
        });

        if ($galat) {
            return back()->with('error', $galat);
        }

        $laporan = Laporan::with(['user', 'teknisi'])->findOrFail($id_laporan);
        $pesan = "Laporan {$laporan->nomor_tiket} tidak selesai: {$data['alasan']}";

        foreach (User::where('role', 'admin')->get() as $admin) {
            $admin->notify(new NotifikasiLonceng($pesan, route('admin.laporan.show', $laporan->id_laporan, false)));
        }

        $laporan->user->notify(new NotifikasiLonceng($pesan, route('pelapor.laporan-saya', [], false) . '#laporan-' . $laporan->id_laporan));

        return redirect()
            ->route('teknisi.detail-laporan', $id_laporan)
            ->with('success', "Laporan {$laporan->nomor_tiket} ditandai tidak selesai. Admin sudah diberi tahu.");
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
