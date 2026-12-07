<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Pelapor\LaporanController as PelaporLaporanController;
use App\Http\Controllers\Teknisi\LaporanController as TeknisiLaporanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Admin\RuanganController as AdminRuanganController;
use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\GedungController as AdminGedungController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;

// Halaman awal: belum login → login; sudah login → halaman sesuai peran
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'pelapor' => redirect()->route('pelapor.laporan-saya'),
        'teknisi' => redirect()->route('teknisi.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        default => abort(403),
    };
})->name('home');


//[LOGIN & LOGOUT]
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    // maks. 5 percobaan per menit untuk setiap email (aturan "login" di AppServiceProvider)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dipanggil skrip di layouts/app saat pengguna mengetik di formulir: sesi diperpanjang tanpa memuat ulang halaman
Route::get('/sesi', fn () => response()->noContent())
    ->middleware('auth')
    ->name('sesi');


//[NOTIFIKASI LONCENG] semua peran
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    Route::get('/notifikasi/{id}', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
});


//[PELAPOR]
Route::middleware(['auth', 'role:pelapor'])->group(function () {
    Route::get('/lapor', [PelaporLaporanController::class, 'create'])
        ->name('pelapor.form-laporan');

    Route::post('/lapor', [PelaporLaporanController::class, 'store'])
        ->name('pelapor.form-laporan.store');

    // riwayat laporan; tiap laporan dibuka lewat dropdown (alamat #laporan-ID membukanya langsung)
    Route::get('/pelapor/laporan-saya', [PelaporLaporanController::class, 'index'])->name('pelapor.laporan-saya');
});


//[TEKNISI]
Route::middleware(['auth', 'role:teknisi'])->group(function () {
    Route::get('/teknisi/dashboard', [TeknisiLaporanController::class, 'dashboard'])->name('teknisi.dashboard');

    // daftar tugas aktif (Ditugaskan/Diproses) milik teknisi yang login
    Route::get('/teknisi/laporan', [TeknisiLaporanController::class, 'index'])->name('teknisi.laporan');

    // riwayat: laporan milik teknisi yang sudah Selesai/Tidak Selesai
    Route::get('/teknisi/riwayat', [TeknisiLaporanController::class, 'riwayat'])->name('teknisi.riwayat');

    Route::get('/teknisi/detail-laporan/{id_laporan}', [TeknisiLaporanController::class, 'detail'])->name('teknisi.detail-laporan');

    // Mulai Perbaikan: Ditugaskan → Diproses
    Route::patch('/teknisi/laporan/{id_laporan}/mulai', [TeknisiLaporanController::class, 'mulai'])->name('teknisi.laporan.mulai');

    // Diproses → Selesai (foto bukti wajib) atau Tidak Selesai (alasan wajib)
    Route::post('/teknisi/laporan/{id_laporan}/selesai', [TeknisiLaporanController::class, 'selesai'])->name('teknisi.laporan.selesai');

    Route::patch('/teknisi/laporan/{id_laporan}/tidak-selesai', [TeknisiLaporanController::class, 'tidakSelesai'])->name('teknisi.laporan.tidak-selesai');
});


//[ADMIN]
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])
        ->name('admin.laporan.index');

    Route::get('/admin/laporan/{id_laporan}', [AdminLaporanController::class, 'show'])
        ->name('admin.laporan.show');

    // laporan yang belum diteruskan + pemeriksaan manual
    Route::get('/admin/laporan-masuk', [AdminLaporanController::class, 'masuk'])
        ->name('admin.laporan.masuk');

    Route::patch('/admin/laporan/{id_laporan}/pemeriksaan', [AdminLaporanController::class, 'periksa'])
        ->name('admin.laporan.periksa');

    // tindak lanjut laporan masuk: tolak (alasan wajib) atau tugaskan ke teknisi
    Route::patch('/admin/laporan/{id_laporan}/tolak', [AdminLaporanController::class, 'tolak'])
        ->name('admin.laporan.tolak');

    Route::patch('/admin/laporan/{id_laporan}/tugaskan', [AdminLaporanController::class, 'tugaskan'])
        ->name('admin.laporan.tugaskan');

    Route::get('/admin/akun', [AdminAkunController::class, 'index'])
        ->name('admin.akun.index');

    Route::patch('/admin/akun/{id_user}', [AdminAkunController::class, 'updateRole'])
        ->name('admin.akun.update-role');

    Route::get('/admin/ruangan', [AdminRuanganController::class, 'index'])
        ->name('admin.ruangan.index');

    Route::post('/admin/ruangan', [AdminRuanganController::class, 'store'])
        ->name('admin.ruangan.store');

    Route::delete('/admin/ruangan/{id_ruangan}', [AdminRuanganController::class, 'destroy'])
        ->name('admin.ruangan.destroy');

    // tambah/hapus gedung dari dropdown di Data Ruangan (dipanggil JavaScript)
    Route::post('/admin/gedung', [AdminGedungController::class, 'store'])
        ->name('admin.gedung.store');

    Route::delete('/admin/gedung/{id_gedung}', [AdminGedungController::class, 'destroy'])
        ->name('admin.gedung.destroy');

    Route::get('/admin/barang', [AdminBarangController::class, 'index'])
        ->name('admin.barang.index');

    Route::post('/admin/barang', [AdminBarangController::class, 'store'])
        ->name('admin.barang.store');

    Route::delete('/admin/barang/{id_barang}', [AdminBarangController::class, 'destroy'])
        ->name('admin.barang.destroy');

    // tambah/hapus kategori dari dropdown di Data Barang (dipanggil JavaScript)
    Route::post('/admin/kategori', [AdminKategoriController::class, 'store'])
        ->name('admin.kategori.store');

    Route::delete('/admin/kategori/{id_kategori}', [AdminKategoriController::class, 'destroy'])
        ->name('admin.kategori.destroy');
});
