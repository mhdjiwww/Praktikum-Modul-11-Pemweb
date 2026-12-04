<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.form');
Route::post('/simpan', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::get('/hasil', [MahasiswaController::class, 'show'])->name('mahasiswa.hasil');
Route::get('/reset', [MahasiswaController::class, 'reset'])->name('mahasiswa.reset');