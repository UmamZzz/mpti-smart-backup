<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard Utama

Route::get('/dashboard', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $role = Auth::user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'seller') {
        return redirect()->route('seller.dashboard');
    }

    if ($role === 'customer') {
        return redirect()->route('customer.dashboard');
    }

    abort(403);

})->middleware([
    'auth',
    'verified'
])->name('dashboard');

// Area Admin
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('produk', ProdukController::class);

    Route::get('/users/seller', [UserController::class, 'indexSeller'])->name('users.seller');

    Route::get('/users/customer', [UserController::class, 'indexCustomer'])->name('users.customer');
});

// Area Seller
Route::middleware(['auth', 'verified', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'seller'])
        ->name('dashboard');

    Route::resource('produk', ProdukController::class);

    Route::get('/penjualan', [DashboardController::class, 'penjualan'])
        ->name('penjualan');

    Route::get('/pendapatan', [DashboardController::class, 'pendapatan'])
        ->name('pendapatan');

    // BARU
    Route::get('/pesanan', [DashboardController::class, 'pesanan'])
        ->name('pesanan');

    Route::post('/pesanan/{id}/status',[DashboardController::class, 'updateStatus'] )->name('pesanan.updateStatus');

    Route::get('/ulasan', [DashboardController::class, 'ulasan'])
        ->name('ulasan');

    Route::get('/profil-toko', [DashboardController::class, 'profilToko'])
        ->name('profil');

    Route::get('/laporan-penjualan', [DashboardController::class, 'laporan'])
        ->name('laporan');

    Route::get(
    '/pengaturan',
    [DashboardController::class, 'pengaturan']
)->name('pengaturan');

Route::post(
    '/pengaturan/password',
    [DashboardController::class, 'updatePassword']
)->name('password.update');

Route::post(
    '/pengaturan/email',
    [DashboardController::class, 'updateEmail']
)->name('email.update');

Route::post(
    '/pengaturan/rekening',
    [DashboardController::class, 'updateRekening']
)->name('rekening.update');

Route::post(
    '/logout-all-devices',
    [DashboardController::class, 'logoutSemuaPerangkat']
)->name('logout.all');

});

// Area Customer
Route::middleware([
    'auth',
    'verified',
    'role:customer'
])
->prefix('customer')
->name('customer.')
->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/produk',
        [ProdukController::class, 'customerIndex']
    )->name('produk.index');

    Route::get(
        '/keranjang',
        [CustomerController::class, 'keranjang']
    )->name('keranjang');

    Route::post(
        '/keranjang/tambah/{id}',
        [CustomerController::class, 'tambahKeranjang']
    )->name('keranjang.tambah');

    Route::any(
        '/checkout',
        [CustomerController::class, 'checkout']
    )->name('checkout');

    Route::any(
        '/checkout/proses',
        [CustomerController::class, 'prosesCheckout']
    )->name('checkout.proses');

    Route::get(
        '/pesanan',
        [CustomerController::class, 'pesanan']
    )->name('pesanan');

    Route::get(
        '/riwayat-pembelian',
        [CustomerController::class, 'riwayatPembelian']
    )->name('riwayat');

    Route::get(
        '/ulasan',
        [CustomerController::class, 'ulasanCustomer']
    )->name('ulasan');

    Route::post(
        '/ulasan/simpan',
        [CustomerController::class, 'simpanUlasan']
    )->name('ulasan.simpan');

    Route::get(
        '/profil',
        [CustomerController::class, 'profilCustomer']
    )->name('profil');

    Route::get(
        '/pengaturan',
        [CustomerController::class, 'pengaturanCustomer']
    )->name('pengaturan');

});
require __DIR__.'/auth.php';

