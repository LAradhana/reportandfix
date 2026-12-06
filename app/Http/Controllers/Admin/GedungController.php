<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use Illuminate\Http\Request;

// Tambah/hapus gedung langsung dari dropdown gedung di halaman Data Ruangan.
// Dipanggil lewat JavaScript (fetch), jadi jawabannya JSON, bukan halaman.
class GedungController extends Controller
{
    public function store(Request $request)
    {
        $request->merge(['nama' => trim((string) $request->nama)]);

        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:gedung,nama_gedung',
        ], [
            'nama.required' => 'Nama gedung wajib diisi.',
            'nama.max' => 'Nama gedung maksimal 100 karakter.',
            'nama.unique' => 'Gedung dengan nama itu sudah ada.',
        ]);

        $gedung = Gedung::create(['nama_gedung' => $data['nama']]);

        return response()->json(['id' => $gedung->id_gedung, 'nama' => $gedung->nama_gedung], 201);
    }

    // Gedung yang masih punya ruangan tidak bisa dihapus
    public function destroy($id_gedung)
    {
        $gedung = Gedung::withCount('ruangan')->findOrFail($id_gedung);

        if ($gedung->ruangan_count > 0) {
            return response()->json([
                'message' => "{$gedung->nama_gedung} masih punya {$gedung->ruangan_count} ruangan, tidak bisa dihapus.",
            ], 422);
        }

        $gedung->delete();

        return response()->json(['message' => "{$gedung->nama_gedung} dihapus."]);
    }
}
