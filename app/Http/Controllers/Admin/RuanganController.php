<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RuanganController extends Controller
{
    // Daftar ruangan + form tambah
    public function index()
    {
        $ruangan = Ruangan::with('gedung')
            ->withCount(['barang', 'laporan'])
            ->orderBy('kode_ruangan')
            ->get();

        return view('admin.pages.ruangan.index', [
            'user' => Auth::user(), // dipakai header admin
            'ruangan' => $ruangan,
            'gedung' => Gedung::orderBy('nama_gedung')->get(),
        ]);
    }

    // Menambah ruangan baru
    public function store(Request $request)
    {
        // kode disimpan huruf besar, mis. "a-202" → "A-202"
        $request->merge(['kode_ruangan' => strtoupper(trim((string) $request->kode_ruangan))]);

        $data = $request->validate([
            'id_gedung' => 'required|exists:gedung,id_gedung',
            'kode_ruangan' => 'required|string|max:20|unique:ruangan,kode_ruangan',
            'nama_ruangan' => 'required|string|max:100',
            'lantai' => 'required|integer|min:1|max:20',
        ], [
            'id_gedung.required' => 'Pilih gedung.',
            'id_gedung.exists' => 'Gedung tidak ditemukan.',
            'kode_ruangan.required' => 'Kode ruangan wajib diisi.',
            'kode_ruangan.max' => 'Kode ruangan maksimal 20 karakter.',
            'kode_ruangan.unique' => 'Kode ruangan sudah dipakai.',
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'nama_ruangan.max' => 'Nama ruangan maksimal 100 karakter.',
            'lantai.required' => 'Lantai wajib diisi.',
            'lantai.integer' => 'Lantai harus berupa angka.',
            'lantai.min' => 'Lantai minimal 1.',
            'lantai.max' => 'Lantai maksimal 20.',
        ]);

        Ruangan::create($data);

        return back()->with('success', "Ruangan {$data['kode_ruangan']} ditambahkan.");
    }

    // Menghapus ruangan (ditolak kalau sudah punya laporan)
    public function destroy($id_ruangan)
    {
        $ruangan = Ruangan::withCount('laporan')->findOrFail($id_ruangan);

        if ($ruangan->laporan_count > 0) {
            return back()->with('error', "Ruangan {$ruangan->kode_ruangan} sudah punya {$ruangan->laporan_count} laporan, tidak bisa dihapus.");
        }

        // barang di ruangan ini ikut terhapus (cascade di database)
        $ruangan->delete();

        return back()->with('success', "Ruangan {$ruangan->kode_ruangan} dihapus.");
    }
}
