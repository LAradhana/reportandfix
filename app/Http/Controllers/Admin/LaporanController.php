<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TugasBaruMail;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use App\Notifications\NotifikasiLonceng;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    // batas tugas aktif (Ditugaskan/Diproses) per teknisi, BR-04
    const MAKS_TUGAS_AKTIF = 3;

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

        // pilihan teknisi untuk penugasan, beserta jumlah tugas aktifnya (slot)
        $teknisi = User::where('role', 'teknisi')
            ->withCount('tugasAktif')
            ->orderBy('nama_user')
            ->get();

        // Tindak lanjut laporan Tidak Selesai: alasan dari teknisi (tersimpan di riwayat)
        $alasanTidakSelesai = null;
        if ($laporan->id_status == 6) {
            $catatan = $laporan->history->where('id_status', 6)->last()?->catatan;
            $alasanTidakSelesai = Str::after($catatan, 'Tidak selesai: ');
        }

        return view('admin.pages.laporan.show', [
            'laporan' => $laporan,
            'laporanLainAktif' => $laporanLainAktif,
            'alasanTidakSelesai' => $alasanTidakSelesai,
            'teknisi' => $teknisi,
            'maksTugas' => self::MAKS_TUGAS_AKTIF,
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

    // Menolak laporan yang sudah diperiksa. Alasan wajib dan bisa dibaca pelapor.
    public function tolak(Request $request, $id_laporan)
    {
        $data = $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $galat = DB::transaction(function () use ($id_laporan, $data) {
            // dikunci supaya dua admin tidak memproses laporan yang sama bersamaan
            $laporan = Laporan::lockForUpdate()->findOrFail($id_laporan);

            if ($laporan->id_status != 1) {
                return "Laporan {$laporan->nomor_tiket} sudah diteruskan, tidak bisa ditolak.";
            }

            if (! $laporan->hasil_pemeriksaan) {
                return 'Simpan hasil pemeriksaan dulu sebelum menolak.';
            }

            $laporan->update([
                'id_status' => 5, // Ditolak
                'alasan_penolakan' => $data['alasan_penolakan'],
            ]);

            HistoryLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user_pengubah' => Auth::id(),
                'id_status' => 5,
                'catatan' => 'Ditolak: ' . $data['alasan_penolakan'],
            ]);

            return null;
        });

        if ($galat) {
            return back()->with('error', $galat);
        }

        $laporan = Laporan::with('user')->findOrFail($id_laporan);

        // lonceng ke pelapor
        $laporan->user->notify(new NotifikasiLonceng(
            "Laporan {$laporan->nomor_tiket} ditolak: {$laporan->alasan_penolakan}",
            route('pelapor.laporan-saya', [], false) . '#laporan-' . $laporan->id_laporan,
        ));

        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', "Laporan {$laporan->nomor_tiket} ditolak.");
    }

    // Menugaskan laporan ke teknisi dengan prioritas. Teknisi maksimal 3 tugas aktif (BR-04).
    public function tugaskan(Request $request, $id_laporan)
    {
        $data = $request->validate([
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'id_teknisi' => [
                'required',
                'integer',
                Rule::exists('users', 'id_user')->where('role', 'teknisi'),
            ],
        ], [
            'prioritas.required' => 'Pilih prioritas.',
            'prioritas.in' => 'Pilihan prioritas tidak valid.',
            'id_teknisi.required' => 'Pilih teknisi.',
            'id_teknisi.exists' => 'Teknisi tidak ditemukan.',
        ]);

        $galat = DB::transaction(function () use ($id_laporan, $data) {
            $laporan = Laporan::lockForUpdate()->findOrFail($id_laporan);

            if ($laporan->id_status != 1) {
                return "Laporan {$laporan->nomor_tiket} sudah diteruskan, tidak bisa ditugaskan lagi.";
            }

            if ($laporan->hasil_pemeriksaan !== 'layak') {
                return 'Laporan hanya bisa ditugaskan bila hasil pemeriksaan "Layak diteruskan".';
            }

            // baris teknisi dikunci, lalu slot dihitung ulang di dalam transaksi,
            // supaya dua penugasan bersamaan tidak membuat teknisi punya lebih dari 3 tugas
            $teknisi = User::lockForUpdate()->findOrFail($data['id_teknisi']);

            if ($teknisi->tugasAktif()->count() >= self::MAKS_TUGAS_AKTIF) {
                return "{$teknisi->nama_user} sudah punya " . self::MAKS_TUGAS_AKTIF . ' tugas aktif. Pilih teknisi lain.';
            }

            $laporan->update([
                'id_status' => 2, // Ditugaskan
                'prioritas' => $data['prioritas'],
                'id_teknisi' => $teknisi->id_user,
            ]);

            HistoryLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user_pengubah' => Auth::id(),
                'id_status' => 2,
                'catatan' => "Ditugaskan ke {$teknisi->nama_user}, prioritas " . ucfirst($data['prioritas']) . '.',
            ]);

            return null;
        });

        if ($galat) {
            return back()->withInput()->with('error', $galat);
        }

        $laporan = Laporan::with(['user', 'teknisi', 'ruangan', 'barang', 'kategori'])->findOrFail($id_laporan);
        $namaBarang = $laporan->barang->nama_lengkap ?? 'Lainnya';

        // lonceng ke teknisi dan pelapor
        $laporan->teknisi->notify(new NotifikasiLonceng(
            "Tugas baru {$laporan->nomor_tiket}: {$namaBarang} di {$laporan->ruangan->kode_ruangan}, prioritas " . ucfirst($laporan->prioritas) . '.',
            route('teknisi.detail-laporan', $laporan->id_laporan, false),
        ));

        $laporan->user->notify(new NotifikasiLonceng(
            "Laporan {$laporan->nomor_tiket} sudah ditugaskan ke teknisi.",
            route('pelapor.laporan-saya', [], false) . '#laporan-' . $laporan->id_laporan,
        ));

        // email ke teknisi; kalau gagal (mis. SMTP bermasalah) penugasan tetap tersimpan
        try {
            Mail::to($laporan->teknisi->email)->send(new TugasBaruMail($laporan));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', "Laporan {$laporan->nomor_tiket} ditugaskan ke {$laporan->teknisi->nama_user}.");
    }
}
