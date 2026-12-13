<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Http\Controllers\TimController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\AdminMiddleware;

// Halaman publik, tanpa login
Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/jadwal', [PublicController::class, 'jadwal'])->name('public.jadwal');
Route::get('/jadwal/{jadwalPertandingan}', [PublicController::class, 'jadwalShow'])->name('public.jadwal.show');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('public.berita.index');
Route::get('/berita/{berita}', [PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::get('/tim', [PublicController::class, 'tim'])->name('public.tim');
Route::get('/tim/{tim}', [PublicController::class, 'timShow'])->name('public.tim.show');
Route::get('/hasil/{hasil}', [PublicController::class, 'hasilShow'])->name('public.hasil.show');
Route::get('/pemain/{pemain}', [PublicController::class, 'pemainShow'])->name('public.pemain.show');

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman admin, wajib login
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/admin', function () {
        return redirect()->route('jadwal.index');
    });

    Route::get('/admin/jadwal/export-pdf', [JadwalPertandinganController::class, 'exportPdf'])
    ->name('jadwal.exportPdf');

    Route::resource('admin/jadwal', JadwalPertandinganController::class)
        ->parameters(['jadwal' => 'jadwalPertandingan'])
        ->names('jadwal');

    // CRUD tambahan
    Route::resource('admin/tim', TimController::class)->except(['show'])->names('tim');
    Route::resource('admin/pemain', PemainController::class)->except(['show'])->names('pemain');
    Route::resource('admin/hasil', HasilController::class)->except(['show'])->names('hasil');
    Route::resource('admin/berita', BeritaController::class)->except(['show'])->names('berita');
});
