<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\LaporanController as MasyarakatLaporanController;
use App\Http\Controllers\Devisi\LaporanController as DevisiLaporanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


Route::get('/login', function () {
    return view('auth.login');
})->name('login');


//[MASYARAKAT-LOGIN]
Route::get('/auth/login-masyarakat', function () {
    return view('auth.masyarakat.login');
})->name('auth.masyarakat.login');

Route::Post('/auth/register-masyarakat', [AuthController::class, 'loginMasyarakat'])
    ->name('login.masyarakat');

//[MASYARAKAT CONTENT]
Route::middleware(['auth', 'role:masyarakat'])->group(function () {
    Route::get('/masyarakat/dashboard', [MasyarakatDashboardController::class, 'index'])
        ->name('masyarakat.dashboard');

    Route::get('/masyarakat/form-laporan', [MasyarakatLaporanController::class, 'create'])
        ->name('masyarakat.form-laporan');

    Route::Post('/masyarakat/form-laporan', [MasyarakatLaporanController::class, 'store'])
        ->name('masyarakat.form-laporan.store');

    Route::get('/masyarakat/detail-laporan/{id_laporan}', [MasyarakatLaporanController::class, 'detailLaporan'])->name('masyarakat.detail-laporan');

    Route::get('/masyarakat/laporan-saya', [MasyarakatLaporanController::class, 'index'])->name('masyarakat.laporan-saya');
});

//[MASYARAKAT LOGOUT]
Route::Post('/logout-masyarakat', [AuthController::class, 'logoutMasyarakat'])->name('logout.masyarakat');

Route::get('/logout-masyarakat', function () {
    return redirect()->route('auth.masyarakat.login');
})->name('logout.masyarakat');
//[MASYARAKAT END]


//[DEVISI-LOGIN]
Route::get('/auth/login-opd', function () {
    return view('auth.devisi.login');
})->name('auth.devisi.login');
Route::post('/login-opd', [AuthController::class, 'loginDevisi'])->name('login.devisi');


//[DEVISI CONTENT]
Route::middleware(['auth', 'role:opd'])->group(function () {
    Route::get('/opd/laporan', [DevisiLaporanController::class, 'index'])->name('devisi.laporan');

    Route::put('/opd/laporan/update', [DevisiLaporanController::class, 'update'])->name('devisi.laporan.update');

    Route::get('/opd/detail-laporan/{id_laporan}', [DevisiLaporanController::class, 'detail'])->name('devisi.detail-laporan');
});

//[DEVISI LOGOUT]
Route::Post('/logout-devisi', [AuthController::class, 'logoutDevisi'])->name('logout.devisi');
//[DEVISI END]
Route::get('/logout-devisi', function () {
    return redirect()->route('auth.devisi.login');
})->name('logout.devisi');
//[DEVISI END]


//[ADMIN CONTENT]
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])
        ->name('admin.laporan.index');

    Route::get('/admin/laporan/{id_laporan}', [AdminLaporanController::class, 'show'])
        ->name('admin.laporan.show');
});

Route::Post('/logout-admin', [AuthController::class, 'logoutAdmin'])->name('logout.admin');
Route::get('/logout-admin', function () {
    return redirect()->route('login');
})->name('logout.admin');

//[ADMIN END]
