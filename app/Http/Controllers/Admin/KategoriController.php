<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

// Tambah/hapus kategori langsung dari dropdown kategori di halaman Data Barang.
// Dipanggil lewat JavaScript (fetch), jadi jawabannya JSON, bukan halaman.
class KategoriController extends Controller
{
    public function store(Request $request)
    {
        $request->merge(['nama' => trim((string) $request->nama)]);

        $data = $request->validate([
            'nama' => 'required|string|max:50|unique:kategori,nama_kategori',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 50 karakter.',
            'nama.unique' => 'Kategori dengan nama itu sudah ada.',
        ]);

        $kategori = Kategori::create(['nama_kategori' => $data['nama']]);

        return response()->json(['id' => $kategori->id_kategori, 'nama' => $kategori->nama_kategori], 201);
    }

    // "Lainnya" selalu ada; kategori yang sudah dipakai barang (termasuk yang
    // ditandai dihapus) atau laporan juga tidak bisa dihapus
    public function destroy($id_kategori)
    {
        $kategori = Kategori::withCount([
            'barang' => fn ($query) => $query->withTrashed(),
            'laporan',
        ])->findOrFail($id_kategori);

        if ($kategori->nama_kategori === 'Lainnya') {
            return response()->json(['message' => 'Kategori Lainnya tidak bisa dihapus.'], 422);
        }

        if ($kategori->barang_count > 0 || $kategori->laporan_count > 0) {
            return response()->json([
                'message' => "Kategori {$kategori->nama_kategori} sudah dipakai {$kategori->barang_count} barang dan {$kategori->laporan_count} laporan, tidak bisa dihapus.",
            ], 422);
        }

        $kategori->delete();

        return response()->json(['message' => "Kategori {$kategori->nama_kategori} dihapus."]);
    }
}
