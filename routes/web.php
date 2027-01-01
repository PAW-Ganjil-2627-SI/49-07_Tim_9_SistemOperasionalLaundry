<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\PelangganController;

// 1. HALAMAN PUBLIK PENGUNJUNG (Tanpa Login)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/pesanan/create', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan/{id}/resi', [PesananController::class, 'resi'])->name('pesanan.resi');

// 2. LOGIN & LOGOUT ADMIN / PETUGAS
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. DASHBOARD ADMIN & PETUGAS (Wajib Login + Middleware Role)
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    // Modul Data Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');

    // Modul Data Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}/edit', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{id}', [PesananController::class, 'update'])->name('pesanan.update');

    // Modul Bahan Pembersih
    Route::get('/bahan', [BahanController::class, 'index'])->name('bahan.index');
    Route::post('/bahan', [BahanController::class, 'store'])->name('bahan.store');
    Route::put('/bahan/{id}', [BahanController::class, 'update'])->name('bahan.update');

    // Modul Kelola Layanan & Tarif (Tambah & Edit)
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::put('/layanan/{id}', [LayananController::class, 'update'])->name('layanan.update');

    // Modul Inventaris Mesin
    Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');
    Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
    Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
    Route::patch('/mesin/{id}/status', [MesinController::class, 'updateStatus'])->name('mesin.updateStatus');
});

// 4. HAPUS DATA KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
    Route::delete('/pesanan/{id}',[PesananController::class, 'destroy'])->name('pesanan.destroy');
    Route::delete('/bahan/{id}', [BahanController::class, 'destroy'])->name('bahan.destroy');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('layanan.destroy');
    Route::delete('/mesin/{id}', [MesinController::class, 'destroy'])->name('mesin.destroy');
});
// 5. ENDPOINT API PUBLIK 
Route::get('/api/layanan', function () {
    return \App\Models\Layanan::all();
});

// Endpoint API untuk praktikum deployment
Route::get('/api/layanans', function () {
    return \App\Models\Layanan::all();
});

Route::get('/api/pesanan', function () {
    return \App\Models\Pesanan::all();
});
