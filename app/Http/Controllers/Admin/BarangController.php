<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // Daftar barang bertingkat: pilih ruangan → pilih kategori → barang dikelompokkan per nama
    // (Meja 1–30 jadi satu kelompok "Meja"), plus form tambah
    public function index(Request $request)
    {
        $ruangan = Ruangan::orderBy('kode_ruangan')->get();
        $kategori = Kategori::orderBy('id_kategori')->get();

        $ruanganDipilih = $ruangan->firstWhere('id_ruangan', $request->query('ruangan'));
        $kategoriDipilih = $ruanganDipilih ? $kategori->firstWhere('id_kategori', $request->query('kategori')) : null;

        // jumlah barang per kategori di ruangan yang dipilih, untuk kartu kategori
        $jumlahPerKategori = collect();

        if ($ruanganDipilih) {
            $jumlahPerKategori = Barang::where('id_ruangan', $ruanganDipilih->id_ruangan)
                ->selectRaw('id_kategori, count(*) as jumlah')
                ->groupBy('id_kategori')
                ->pluck('jumlah', 'id_kategori');
        }

        // barang kategori yang dipilih, dikelompokkan per nama barang
        $kelompokBarang = collect();

        if ($kategoriDipilih) {
            $kelompokBarang = Barang::where('id_ruangan', $ruanganDipilih->id_ruangan)
                ->where('id_kategori', $kategoriDipilih->id_kategori)
                ->withCount(['laporan as laporan_aktif_count' => function ($query) {
                    $query->whereIn('id_status', [1, 2, 3]); // Dilaporkan, Ditugaskan, Diproses
                }])
                ->orderBy('nama_barang')
                ->orderBy('nomor_urut')
                ->get()
                ->groupBy('nama_barang');
        }

        return view('admin.pages.barang.index', [
            'ruangan' => $ruangan,
            'kategori' => $kategori,
            'ruanganDipilih' => $ruanganDipilih,
            'kategoriDipilih' => $kategoriDipilih,
            'jumlahPerKategori' => $jumlahPerKategori,
            'kelompokBarang' => $kelompokBarang,
        ]);
    }

    // Menambah satu atau banyak barang sekaligus, nomor urut otomatis
    public function store(Request $request)
    {
        // "meja" → "Meja" supaya penamaan seragam
        $request->merge(['nama_barang' => ucfirst(trim((string) $request->nama_barang))]);

        $data = $request->validate([
            'id_ruangan' => 'required|exists:ruangan,id_ruangan',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_barang' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:1|max:100',
        ], [
            'id_ruangan.required' => 'Pilih ruangan.',
            'id_ruangan.exists' => 'Ruangan tidak ditemukan.',
            'id_kategori.required' => 'Pilih kategori.',
            'id_kategori.exists' => 'Kategori tidak ditemukan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 50 karakter.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'jumlah.max' => 'Jumlah maksimal 100 sekali tambah.',
        ]);

        [$awal, $akhir] = DB::transaction(function () use ($data) {
            // lanjutkan dari nomor terbesar, termasuk barang yang sudah ditandai dihapus,
            // supaya nomor lama tidak dipakai ulang
            $nomorTerakhir = Barang::withTrashed()
                ->where('id_ruangan', $data['id_ruangan'])
                ->where('nama_barang', $data['nama_barang'])
                ->max('nomor_urut') ?? 0;

            for ($i = 1; $i <= $data['jumlah']; $i++) {
                Barang::create([
                    'id_ruangan' => $data['id_ruangan'],
                    'id_kategori' => $data['id_kategori'],
                    'nama_barang' => $data['nama_barang'],
                    'nomor_urut' => $nomorTerakhir + $i,
                ]);
            }

            return [$nomorTerakhir + 1, $nomorTerakhir + $data['jumlah']];
        });

        $kode = Ruangan::find($data['id_ruangan'])->kode_ruangan;
        $rentang = $awal === $akhir
            ? "{$data['nama_barang']} {$awal}"
            : "{$data['nama_barang']} {$awal}–{$akhir}";

        return redirect()
            ->route('admin.barang.index', ['ruangan' => $data['id_ruangan'], 'kategori' => $data['id_kategori']])
            ->with('success', "{$data['jumlah']} barang ditambahkan di {$kode}: {$rentang}.");
    }

    // Menandai barang dihapus (SoftDeletes): hilang dari daftar dan dropdown,
    // tetapi laporan lama tetap menampilkan namanya
    public function destroy($id_barang)
    {
        $barang = Barang::with('ruangan')->findOrFail($id_barang);

        $laporanAktif = $barang->laporan()->whereIn('id_status', [1, 2, 3])->count();

        if ($laporanAktif > 0) {
            return back()->with('error', "{$barang->nama_lengkap} di {$barang->ruangan->kode_ruangan} masih punya {$laporanAktif} laporan aktif, tidak bisa ditandai dihapus.");
        }

        $barang->delete();

        return back()->with('success', "{$barang->nama_lengkap} di {$barang->ruangan->kode_ruangan} ditandai dihapus.");
    }
}
