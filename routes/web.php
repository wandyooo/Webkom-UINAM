<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminUjianController;
use App\Http\Controllers\MahasiswaUjianController;

Auth::routes();

Route::get('/', [Controller::class, 'index'])->name('mahasiswa.dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {


    Route::get('/dashboard', [MateriController::class, 'index'])->name('admin.dashboard');

    Route::get('/materi', [MateriController::class, 'index'])->name('admin.materi.index');
    Route::post('/materi', [MateriController::class, 'store'])->name('admin.materi.store');
    Route::put('/materi/{materi}', [MateriController::class, 'update'])->name('admin.materi.update');
    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])->name('admin.materi.destroy');

    Route::get('/simulasi', [AdminUjianController::class, 'index'])->name('admin.simulasi');
    Route::post('/simulasi/soal', [AdminUjianController::class, 'store'])->name('admin.soal.store');
    Route::delete('/simulasi/soal/{id}', [AdminUjianController::class, 'destroy'])->name('admin.soal.destroy');
});

Route::middleware(['auth', 'mahasiswa'])->group(function () {
    Route::get('/dashboard', [Controller::class, 'index'])->name('mahasiswa.dashboard');
    Route::get('/detailMateri', [Controller::class, 'detailMateri'])->name('mahasiswa.detailMateri');

    Route::get('/simulasi', [MahasiswaUjianController::class, 'index'])->name('mahasiswa.simulasi');
    Route::post('/simulasi/submit', [MahasiswaUjianController::class, 'submit'])->name('mahasiswa.simulasi.submit');
    Route::post('/mahasiswa/ujian/auto-submit', [MahasiswaUjianController::class, 'autoSubmit'])->name('mahasiswa.autoSubmit');

    Route::get('/hasil-simulasi/{id}', [MahasiswaUjianController::class, 'hasil'])->name('mahasiswa.hasil');
    Route::get('/mahasiswa/riwayat', [MahasiswaUjianController::class, 'riwayat'])->name('mahasiswa.riwayat');
});
