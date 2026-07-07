<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TentangController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('produk.index');
});

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('authenticate');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Semua User Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| Tentang
|--------------------------------------------------------------------------
*/

Route::get('/tentang', [TentangController::class, 'index'])
    ->name('tentang');

/*
|--------------------------------------------------------------------------
| Profil
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::view('/profil', 'profil')
        ->name('profil');

});

/*
|--------------------------------------------------------------------------
| Buku (Semua User)
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');

/*
|--------------------------------------------------------------------------
| Buku (Pustakawan)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    Route::get('/buku/create', [BukuController::class, 'create'])
        ->name('buku.create');

    Route::post('/buku', [BukuController::class, 'store'])
        ->name('buku.store');

    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])
        ->name('buku.edit');

    Route::put('/buku/{id}', [BukuController::class, 'update'])
        ->name('buku.update');

    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])
        ->name('buku.destroy');

    Route::get('/buku/pdf/export', [BukuController::class, 'exportPdf'])
        ->name('buku.pdf');

});

/*
|--------------------------------------------------------------------------
| Produk (Semua User)
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

/*
|--------------------------------------------------------------------------
| Produk (Admin Produk)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_produk'])->group(function () {

    Route::get('/produk/create', [ProdukController::class, 'create'])
        ->name('produk.create');

    Route::post('/produk', [ProdukController::class, 'store'])
        ->name('produk.store');

    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])
        ->name('produk.edit');

    Route::put('/produk/{id}', [ProdukController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

    Route::get('/produk/pdf/export', [ProdukController::class, 'exportPdf'])
        ->name('produk.pdf');

});

/*
|--------------------------------------------------------------------------
| Customer Produk
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer_produk'])->group(function () {

    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/create', [PesananController::class, 'create'])
        ->name('pesanan.create');

    Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

    Route::get('/pesanan/{id}', [PesananController::class, 'show'])
        ->name('pesanan.show');

});

/*
|--------------------------------------------------------------------------
| Admin Kelola Pesanan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_produk'])->group(function () {

    Route::get('/admin/pesanan', [PesananController::class, 'adminIndex'])
        ->name('admin.pesanan');

    Route::put('/admin/pesanan/{id}', [PesananController::class, 'updateStatus'])
        ->name('admin.updateStatus');

    Route::get('/admin/pesanan/pdf', [PesananController::class, 'exportPdf'])
        ->name('pesanan.pdf');

});