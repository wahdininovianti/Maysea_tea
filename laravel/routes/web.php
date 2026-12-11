<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    Route::get('/operasional', function () {
        return view('operasional.index');
    })->name('operasional.index');

    Route::get('/pengguna', function () {
        return view('pengguna.index');
    })->name('pengguna.index');
});