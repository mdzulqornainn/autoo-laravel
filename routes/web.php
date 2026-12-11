<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoKeamananController;
use App\Http\Controllers\JenisServisController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengingatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\SopirController;
use App\Http\Controllers\SukuCadangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute AutoOto
|--------------------------------------------------------------------------
| Publik  : landing, login (routes/auth.php)
| Login   : dashboard (admin/sopir), servis (lihat & catat), pengingat, profil
| Admin   : master data, edit/hapus servis, laporan, audit log, demo keamanan
| Semua form memakai CSRF token (@csrf) — middleware VerifyCsrfToken aktif.
*/

// ------------------------------------------------------------------ publik
Route::view('/', 'pages.landing')->name('landing');

// ------------------------------------------------------- semua pengguna login
Route::middleware('auth')->group(function () {
    // Satu URL dashboard, isi berbeda sesuai role
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Transaksi servis: sopir boleh lihat & catat (dibatasi Policy + scope)
    Route::get('/servis', [ServisController::class, 'index'])->name('servis.index');
    Route::get('/servis/create', [ServisController::class, 'create'])->name('servis.create');
    Route::post('/servis', [ServisController::class, 'store'])->name('servis.store');
    Route::get('/servis/{servis}', [ServisController::class, 'show'])->name('servis.show');

    Route::get('/pengingat', [PengingatController::class, 'index'])->name('pengingat.index');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ------------------------------------------------------------ khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Edit & hapus servis hanya admin (AB-29)
    Route::get('/servis/{servis}/edit', [ServisController::class, 'edit'])->name('servis.edit');
    Route::put('/servis/{servis}', [ServisController::class, 'update'])->name('servis.update');
    Route::delete('/servis/{servis}', [ServisController::class, 'destroy'])->name('servis.destroy');

    // CRUD master (tanpa halaman show; detail cukup di tabel index)
    Route::resource('kendaraan', KendaraanController::class)->except('show');
    Route::resource('bengkel', BengkelController::class)->except('show');
    Route::resource('jenis-servis', JenisServisController::class)
        ->except('show')->parameters(['jenis-servis' => 'jenisServis']);
    Route::resource('suku-cadang', SukuCadangController::class)
        ->except('show')->parameters(['suku-cadang' => 'sukuCadang']);
    Route::resource('sopir', SopirController::class)
        ->except('show')->parameters(['sopir' => 'sopir']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export/{jenis}', [LaporanController::class, 'export'])
        ->whereIn('jenis', ['bulanan', 'bengkel', 'jenis-servis', 'kendaraan', 'suku-cadang', 'stok'])
        ->name('laporan.export');

    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');

    // Halaman pembuktian anti SQL Injection — hanya tersedia di mode local
    Route::get('/demo-keamanan', [DemoKeamananController::class, 'index'])
        ->name('demo-keamanan');
});

require __DIR__.'/auth.php';
