<?php

namespace App\Http\Controllers\Pelapor;

use App\Http\Controllers\Controller;
use App\Mail\LaporanBaruMail;
use App\Models\Barang;
use App\Models\FotoLaporan;
use App\Models\HistoryLaporan;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Ruangan;
use App\Models\User;
use App\Notifications\NotifikasiLonceng;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    // Laporan Saya: semua laporan milik pelapor ini, beserta foto dan riwayat status
    // (dibuka per laporan lewat dropdown di halaman)
    public function index()
    {
        $user = Auth::user();
        /** @var user $user */
        $laporan = $user->laporan()
            ->with([
                'ruangan',
                'barang',
                'kategori',
                'statusLaporan',
                'teknisi',
                'foto',
                'history' => fn ($query) => $query->with(['statusLaporan', 'userPengubah'])->oldest(),
            ])
            ->latest()
            ->get();
        return view('pelapor.laporan-saya', compact('laporan'));
    }

    // Form lapor: pilih ruangan → barang di ruangan itu (atau "Lainnya")
    public function create()
    {
        $ruangan = Ruangan::with('gedung')->orderBy('kode_ruangan')->get();

        // Barang per ruangan untuk dropdown kedua; diisi JavaScript saat ruangan dipilih.
        // Barang yang ditandai dihapus otomatis tidak ikut (SoftDeletes).
        $barangPerRuangan = Barang::with('kategori')->get()
            ->sortBy(fn ($b) => sprintf('%s|%05d', $b->nama_barang, $b->nomor_urut))
            ->groupBy('id_ruangan')
            ->map(fn ($daftar) => $daftar->map(fn ($b) => [
                'id' => $b->id_barang,
                'nama' => $b->nama_lengkap,
                'kategori' => $b->kategori->nama_kategori,
            ])->values());

        return view('pelapor.form-laporan', [
            'ruangan' => $ruangan,
            'barangPerRuangan' => $barangPerRuangan,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
        ]);
    }

    // Menyimpan laporan baru: status Dilaporkan, foto kerusakan, riwayat status,
    // lalu memberi tahu admin (email + lonceng)
    public function store(Request $request)
    {
        $lainnya = $request->input('id_barang') === 'lainnya';

        $data = $request->validate([
            'id_ruangan' => 'required|exists:ruangan,id_ruangan',
            // barang harus ada di ruangan yang dipilih dan belum ditandai dihapus
            'id_barang' => $lainnya ? 'required' : [
                'required',
                Rule::exists('barang', 'id_barang')
                    ->where('id_ruangan', $request->input('id_ruangan'))
                    ->whereNull('deleted_at'),
            ],
            // kategori dipilih sendiri hanya bila barangnya "Lainnya"
            'id_kategori' => $lainnya ? 'required|exists:kategori,id_kategori' : 'nullable',
            'deskripsi' => 'required|string|max:1000',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120', // 5 MB
        ], [
            'id_ruangan.required' => 'Pilih ruangan.',
            'id_ruangan.exists' => 'Ruangan tidak ditemukan.',
            'id_barang.required' => 'Pilih barang yang rusak.',
            'id_barang.exists' => 'Barang tidak ada di ruangan ini.',
            'id_kategori.required' => 'Pilih kategori kerusakan.',
            'id_kategori.exists' => 'Kategori tidak ditemukan.',
            'deskripsi.required' => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'foto.required' => 'Foto kerusakan wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
            'foto.uploaded' => 'Foto gagal diunggah, coba lagi (maks. 5 MB).',
        ]);

        // Kategori otomatis mengikuti barang; "Lainnya" → kategori pilihan pelapor
        if ($lainnya) {
            $idBarang = null;
            $idKategori = $data['id_kategori'];
        } else {
            $barang = Barang::findOrFail($data['id_barang']);
            $idBarang = $barang->id_barang;
            $idKategori = $barang->id_kategori;
        }

        $user = Auth::user();
        $pathFoto = $request->file('foto')->store('laporan', 'public');

        try {
            $laporan = DB::transaction(function () use ($data, $idBarang, $idKategori, $user, $pathFoto) {
                // Nomor tiket: RF-tanggal-urutan hari itu, mis. RF-20261206-001.
                // Urutan = nomor terbesar hari ini + 1; baris dikunci (lockForUpdate) supaya dua laporan
                // yang dikirim bersamaan tidak mendapat nomor yang sama.
                $awalan = 'RF-' . now()->format('Ymd') . '-';
                $tiketTerakhir = Laporan::where('nomor_tiket', 'like', $awalan . '%')
                    ->orderByDesc('nomor_tiket')
                    ->lockForUpdate()
                    ->value('nomor_tiket');
                $urutan = $tiketTerakhir ? (int) substr($tiketTerakhir, strlen($awalan)) + 1 : 1;
                $nomorTiket = $awalan . str_pad($urutan, 3, '0', STR_PAD_LEFT);

                $laporan = Laporan::create([
                    'nomor_tiket' => $nomorTiket,
                    'id_user' => $user->id_user,
                    'id_ruangan' => $data['id_ruangan'],
                    'id_barang' => $idBarang,
                    'id_kategori' => $idKategori,
                    'deskripsi' => $data['deskripsi'],
                    'id_status' => 1, // Dilaporkan
                ]);

                FotoLaporan::create([
                    'id_laporan' => $laporan->id_laporan,
                    'jenis' => 'kerusakan',
                    'path_file' => $pathFoto,
                ]);

                // setiap perubahan status dicatat di riwayat
                HistoryLaporan::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_user_pengubah' => $user->id_user,
                    'id_status' => 1,
                    'catatan' => 'Laporan dibuat.',
                ]);

                return $laporan;
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathFoto); // foto tidak dibiarkan tertinggal bila penyimpanan gagal
            throw $e;
        }

        // Beri tahu semua admin: lonceng + email
        $laporan->load(['ruangan', 'barang', 'kategori']);
        $namaBarang = $laporan->barang->nama_lengkap ?? 'Lainnya';
        $pesan = "Laporan baru {$laporan->nomor_tiket}: {$namaBarang} di {$laporan->ruangan->kode_ruangan}.";

        foreach (User::where('role', 'admin')->get() as $admin) {
            $admin->notify(new NotifikasiLonceng($pesan, route('admin.laporan.show', $laporan->id_laporan, false)));

            try {
                Mail::to($admin->email)->send(new LaporanBaruMail($laporan));
            } catch (\Throwable $e) {
                report($e); // email gagal (mis. SMTP bermasalah) tidak membatalkan laporan
            }
        }

        return redirect()
            ->route('pelapor.laporan-saya')
            ->with('success', "Laporan terkirim dengan nomor tiket {$laporan->nomor_tiket}.");
    }
}
