<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeralatanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute SIPINJAM
|--------------------------------------------------------------------------
| Alur aplikasi: Login -> Beranda (dilindungi) -> kelola data -> data relasi
| -> Logout. Rute kategori dijaga oleh middleware peran:admin.
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');

    Route::resource('peralatan', PeralatanController::class);
    Route::resource('peminjaman', PeminjamanController::class)->except(['show']);

    // Hanya admin yang boleh mengelola kategori.
    Route::middleware('peran:admin')->group(function () {
        Route::resource('kategori', KategoriController::class);
    });
});
