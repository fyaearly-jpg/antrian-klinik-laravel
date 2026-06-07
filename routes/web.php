<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman Utama (Landing Page)
Route::get('/', [AuthController::class, 'landing']);

// Halaman Register
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

// Halaman Login
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'prosesLogin']);

// Route sementara untuk Dashboard setelah berhasil login
Route::get('/dashboard_pasien', function () { return "Selamat Datang di Dashboard Pasien!"; });
Route::get('/dashboard_petugas', function () { return "Selamat Datang di Dashboard Petugas!"; });
Route::get('/dashboard_admin', function () { return "Selamat Datang di Dashboard Admin!"; });
Route::get('/tes', function () {
    return 'Server Laravel berhasil membaca rute baru!';
});