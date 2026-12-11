<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GerobakController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    Route::get('/operasional', function () {
        return view('operasional.index');
    })->name('operasional.index');

<<<<<<< HEAD
    Route::get('/pengguna', function () {
        return view('pengguna.index');
    })->name('pengguna.index');
=======
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute bersama (admin & staff)
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/dashboard', [GerobakController::class, 'index'])->name('dashboard');
        Route::post('/dashboard', [GerobakController::class, 'store'])->name('dashboard.store');

        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    });

    // Rute khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');

        Route::get('/menus/manage', [MenuController::class, 'manage'])->name('menus.manage');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');

        Route::get('/menus/availability', [MenuController::class, 'availability'])->name('menus.availability');
        Route::patch('/menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    });
>>>>>>> main
});