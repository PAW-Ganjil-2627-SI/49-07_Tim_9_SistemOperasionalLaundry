<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Tes koneksi database
Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
});

// Route yang bisa diakses Admin dan Petugas
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    Route::get('/mesin', [MesinController::class, 'index'])
        ->name('mesin.index');

    Route::get('/mesin/create', [MesinController::class, 'create']);

    Route::post('/mesin', [MesinController::class, 'store']);

    Route::patch('/mesin/{id}/status', [MesinController::class, 'updateStatus']);

});

// Route khusus Admin untuk menghapus data
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/mesin/{id}', [MesinController::class, 'destroy']);

});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');