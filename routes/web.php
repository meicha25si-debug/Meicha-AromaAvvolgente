<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukKueController;
use App\Http\Controllers\KategoriKueController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesanMasukController;
use App\Http\Controllers\TestimonialController;
use App\Models\ProdukKue;

// Halaman Guest
Route::get('/', function () {

    // Pengunjung yang belum login harus login terlebih dahulu.
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Jika Admin membuka halaman Guest, logout otomatis.
    if (auth()->user()->role !== 'pelanggan') {
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Silakan login menggunakan akun Pelanggan untuk mengakses halaman Guest.');
    }

    // Hanya Pelanggan yang dapat melihat halaman Guest.
    $produkKues = ProdukKue::with('images')->latest()->get();

    // Hanya testimonial yang sudah disetujui Admin ditampilkan.
    $testimonials = \App\Models\Testimonial::with('pelanggan')
        ->where('status', 'disetujui')
        ->latest()
        ->take(3)
        ->get();

    return view('guest.home', compact('produkKues', 'testimonials'));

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

// Keranjang Belanja Pelanggan
Route::middleware(['auth', 'checkrole:pelanggan'])->group(function () {

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');

    Route::put('/keranjang/{cartItemId}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{cartItemId}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Checkout dan pemesanan pelanggan
    Route::get('/checkout', [PesananController::class, 'create'])
        ->name('checkout.create');

    Route::post('/checkout', [PesananController::class, 'store'])
        ->name('checkout.store');

    // Kirim pesan Contact Us
    Route::post('/contact-us', [PesanMasukController::class, 'store'])
        ->name('contact.store');

    // Riwayat dan detail pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/{id}', [PesananController::class, 'show'])
        ->name('pesanan.show');

    // Testimonial Pelanggan
    Route::get('/pesanan/{pesananId}/testimonial', [TestimonialController::class, 'create'])
        ->name('testimonial.create');

    Route::post('/pesanan/{pesananId}/testimonial', [TestimonialController::class, 'store'])
        ->name('testimonial.store');

});

// Halaman Admin dan seluruh CRUD
Route::middleware(['auth', 'checkrole:Super Admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');


    // Manajemen Pesanan
    Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])
        ->name('admin.pesanan.index');

    Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])
        ->name('admin.pesanan.show');

    Route::patch('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'update'])
        ->name('admin.pesanan.update');
    // Manajemen Pesan dan Masukan
    Route::get('/admin/pesan-masukan', [PesanMasukController::class, 'index'])
        ->name('admin.pesan-masukan.index');

    Route::get('/admin/pesan-masukan/{pesanMasuk}', [PesanMasukController::class, 'show'])
        ->name('admin.pesan-masukan.show');

    Route::delete('/admin/pesan-masukan/{pesanMasuk}', [PesanMasukController::class, 'destroy'])
        ->name('admin.pesan-masukan.destroy');

    // Manajemen Testimonial
    Route::get('/admin/testimonials', [TestimonialController::class, 'adminIndex'])
        ->name('admin.testimonials.index');

    Route::patch('/admin/testimonials/{testimonial}/approve', [TestimonialController::class, 'approve'])
        ->name('admin.testimonials.approve');

    Route::delete('/admin/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])
        ->name('admin.testimonials.destroy');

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








