<?php

use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TokenMasuk;

Route::get('beranda', function () {
    return view('blog');
});

Route::get('/about', function () {
    return view('about', ["nama" => "Aditya Haryani"]);
});

Route::get('/contact', function () {
    return view('contact');
});

Route::fallback(function () {
    return view('404');
});

/* ================= KELAS ================= */

Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');

Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])
    ->name('kelas.edit');

Route::put('/kelas/{id}', [KelasController::class, 'update'])
    ->name('kelas.update');

Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])
    ->name('kelas.destroy');


/* ================= SISWA ================= */

Route::get('/', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');

Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])
    ->name('siswa.edit');

Route::put('/siswa/{id}', [SiswaController::class, 'update'])
    ->name('siswa.update');

Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])
    ->name('siswa.destroy');


