<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukKueController;
use App\Http\Controllers\KategoriKueController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Models\ProdukKue;

// Halaman Guest
Route::get('/', function () {
    $produkKues = ProdukKue::with('images')->latest()->get();

    return view('guest.home', compact('produkKues'));
})->name('guest.home');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');


 // Password Reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

    // Reset password
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');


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
Route::get('/auth/redirect-google',
    [AuthController::class, 'redirectToGoogle']
)->name('redirect.google');

Route::get('/google/callback',
    [AuthController::class, 'handleGoogleCallback']
)->name('google.callback');




