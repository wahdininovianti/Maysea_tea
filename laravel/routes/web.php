<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GerobakController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PengaturanPenggunaController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/operasional', function () {
        return view('operasional.index');
    })->name('operasional.index');

    Route::get('/pengguna', function () {
        return view('pengguna.index');
    })->name('pengguna.index');

    // Rute bersama (admin & staff)
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/dashboard', [GerobakController::class, 'index'])->name('dashboard');
        Route::post('/dashboard', [GerobakController::class, 'store'])->name('dashboard.store');

        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');

        // US-06, US-07, US-08: Catat transaksi, Hitung pembayaran & Riwayat transaksi
        Route::get('/transaksi/catat', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi/ke-pembayaran', [TransaksiController::class, 'toPembayaran'])->name('transaksi.checkout');
        Route::get('/transaksi/pembayaran', [TransaksiController::class, 'pembayaran'])->name('transaksi.pembayaran');
        Route::post('/transaksi/simpan', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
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

        // US-09 & US-10: Laporan penjualan & Kelola pengguna
        Route::get('/laporan/penjualan', [TransaksiController::class, 'laporan'])->name('laporan.penjualan');
        Route::get('/pengaturan/pengguna', [PengaturanPenggunaController::class, 'index'])->name('pengaturan.pengguna');
    });
});