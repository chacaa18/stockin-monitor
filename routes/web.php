<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PrintController;

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (harus login dulu)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('penerimaan.index');
    });
    Route::resource('barang', BarangController::class);
    Route::resource('penerimaan', PenerimaanController::class);
    Route::get('scan/{kode}', [BarangController::class, 'scan'])->name('scan');
    Route::get('cetak/{id}', [PrintController::class, 'cetak'])->name('cetak');
});