<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukKueController;
use App\Http\Controllers\KategoriKueController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// Halaman Guest
Route::view('/', 'guest.home')->name('guest.home');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Admin dan seluruh CRUD
Route::middleware(['auth', 'checkrole:Super Admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Produk Kue
    Route::resource('produk-kue', ProdukKueController::class);

    // CRUD Kategori Kue
    Route::resource('kategori-kue', KategoriKueController::class);

    // CRUD Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // CRUD User
    Route::resource('user', UserController::class);

});
