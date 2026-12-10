<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute bersama (admin & staff)
    Route::middleware('role:admin,staff')->group(function () {
        // Isi rute operasional bersama (misal US-01 s.d. US-06 sesuai kesepakatan tim)
    });

    // Rute khusus admin
    Route::middleware('role:admin')->group(function () {
        // Isi rute khusus admin (misal kelola menu, pengguna, atau laporan sesuai kesepakatan tim)
    });
});