<?php

use App\Http\Controllers\alatpraktikumController;
use App\Http\Controllers\peminjamanController;
use App\Http\Controllers\pengembalianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [alatpraktikumController::class, 'dashboard']);

Route::get('/peminjaman', [peminjamanController::class, 'index']);

Route::get('/pengembalian', [pengembalianController::class, 'index']);

Route::get('/kelola_alat', function () {
    return view('kelola.kelola_alat');
});

    
Route::get('/history', function () {
    return view('history');
});

Route::resource('alatpraktikum', alatpraktikumController::class); 

Route::get('/dashboard', [alatpraktikumController::class, 'dashboard']);

Route::get('/status_alat', [alatpraktikumController::class, 'status']);

// fungsi reload
Route::get('/status_alat/reload', [alatpraktikumController::class, 'reload']);

// Route untuk peminjaman QR Code (POST)
Route::post('/peminjaman/check', [peminjamanController::class, 'check']);
Route::post('/peminjaman/borrow', [peminjamanController::class, 'store']);

Route::post('/pengembalian/borrow', [pengembalianController::class, 'store']);

Route::get('/alatpraktikum/{id}/show', [AlatPraktikumController::class, 'show']);

Route::get('/history', [pengembalianController::class, 'history']);
Route::delete('/history/{id}', [pengembalianController::class, 'destroy']);

Route::post('/history/delete-multiple', [pengembalianController::class, 'deleteMultiple']);

Route::get('/cek-terlambat', [pengembalianController::class, 'cekTerlambat']);

Route::get('/notifikasi', [pengembalianController::class, 'notifikasi']);