<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
<<<<<<< HEAD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/dashboard', function () {
        return redirect()->route('dashboard')->with('status', 'Catatan operasional gerobak disimpan.');
    })->name('dashboard.store');

    // Modul Menu Minuman (US-02 s.d. US-05)
    Route::get('/menus', function () {
        return view('menus.index');
    })->name('menus.index');

    Route::get('/menus/create', function () {
        return view('menus.create');
    })->name('menus.create');

    Route::post('/menus', function () {
        return redirect()->route('menus.index')->with('status', 'Menu berhasil ditambahkan.');
    })->name('menus.store');

    Route::get('/menus/manage', function () {
        return view('menus.manage');
    })->name('menus.manage');

    Route::put('/menus/{menu}', function ($menu) {
        return redirect()->route('menus.manage')->with('status', 'Perubahan menu disimpan.');
    })->name('menus.update');

    Route::get('/menus/availability', function () {
        return view('menus.availability');
    })->name('menus.availability');

    Route::patch('/menus/{menu}/toggle', function ($menu) {
        return redirect()->route('menus.availability')->with('status', 'Status ketersediaan menu diperbarui.');
    })->name('menus.toggle');

    Route::delete('/menus/{menu}', function ($menu) {
        return redirect()->route('menus.availability')->with('status', 'Menu dihapus.');
    })->name('menus.destroy');
});
=======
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
>>>>>>> origin/feat/setup-layout-auth
