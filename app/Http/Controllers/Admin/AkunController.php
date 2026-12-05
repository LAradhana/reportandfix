<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    // Daftar semua akun, dikelompokkan per peran
    public function index()
    {
        $akun = User::orderBy('role')->orderBy('nama_user')->get();

        return view('admin.pages.akun.index', [
            'user' => Auth::user(), // dipakai header admin
            'akun' => $akun,
            'adminUtama' => config('app.admin_utama'),
        ]);
    }

    // Mengubah peran satu akun
    public function updateRole(Request $request, $id_user)
    {
        $request->validate([
            'role' => 'required|in:pelapor,teknisi,admin',
        ], [
            'role.required' => 'Pilih peran.',
            'role.in' => 'Peran tidak valid.',
        ]);

        $user = User::findOrFail($id_user);

        // Admin tidak boleh mengubah perannya sendiri
        if ($user->id_user === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa mengubah peran akun Anda sendiri.');
        }

        // Peran admin utama tidak boleh diubah oleh siapa pun
        if ($user->email === config('app.admin_utama')) {
            return back()->with('error', 'Peran admin utama tidak bisa diubah.');
        }

        // Teknisi yang masih punya tugas aktif (2 Ditugaskan, 3 Diproses) tidak boleh dipindah peran,
        // supaya tugasnya tidak kehilangan pemilik
        if ($user->role === 'teknisi' && $request->role !== 'teknisi') {
            $tugasAktif = Laporan::where('id_teknisi', $user->id_user)
                ->whereIn('id_status', [2, 3])
                ->count();

            if ($tugasAktif > 0) {
                return back()->with('error', "{$user->nama_user} masih punya {$tugasAktif} tugas aktif. Selesaikan dulu sebelum mengubah perannya.");
            }
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "Peran {$user->nama_user} diubah menjadi {$request->role}.");
    }
}
