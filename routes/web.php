
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RiwayatStokController;
use App\Http\Controllers\StokController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('barang', BarangController::class);

Route::get('/transaksi', [TransaksiController::class, 'index'])
    ->name('transaksi.index');

Route::post('/transaksi', [TransaksiController::class, 'store'])
    ->name('transaksi.store');

Route::get('/riwayat-stok', [RiwayatStokController::class, 'index'])
    ->name('riwayat-stok.index');

Route::get('/barang-masuk', [StokController::class, 'index'])
    ->name('barang-masuk.index');

Route::post('/barang-masuk', [StokController::class, 'store'])
    ->name('barang-masuk.store');

Route::post('/barang/tambah-stok', [BarangController::class, 'tambahStok'])
    ->name('barang.tambahStok');
