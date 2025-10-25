<?php

use App\Models\PenerimaanBarang;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PengeluaranBarangController;
use App\Http\Controllers\LaporanPenerimaanController;
use App\Models\Product;

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::get('/', function () {return redirect()->route('login');})->middleware('guest');
Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.handle') ->middleware('guest'); 
Route::get('/register', [RegisterController::class, 'index'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'handleRegister'])->name('register.handle')->middleware('guest');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('get-data')->as('get-data.')->group(function(){
    Route::get('/produk', [ProductController::class, 'getData'])->name('produk');
    Route::get('cek-stok-produk', [ProductController::class, 'cekStok'])->name('cek-stok');
    Route::get('cek-harga-produk', [ProductController::class, 'cekHarga'])->name('cek-harga');
    });

Route::middleware('admin')->group(function(){
Route::prefix('dashboard/users')->as('users.')->controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::post('/ganti-password', 'gantiPassword')->name('ganti-password');
    Route::post('/reset-password', 'resetPassword')->name('reset-password');
    });

Route::prefix('master-data')->as('master-data.')->group(function(){
    Route::prefix('kategori')->as('kategori.')->controller(KategoriController::class)->group(function(){
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{id}', 'update')->name('update');  
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    });
    Route::prefix('product')->as('product.')->controller(ProductController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    });
 });

Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
});

Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{id}', 'update')->name('update'); 
    Route::delete('/{id}', 'destroy')->name('destroy');
});

Route::prefix('laporan')->as('laporan.')->group(function () {
    Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group(function () {
    Route::get('/laporan', 'laporan')->name('laporan');
    Route::get('/laporan/{nomor_penerimaan}/detail','detailLaporan')->name('detail-laporan');
    Route::get('/export/pdf', 'exportPdf')->name('export-pdf');
    Route::get('/export/excel', 'exportExcel')->name('export-excel');
    Route::get('/export/pdf/{nomor_penerimaan}', 'exportPdfDetail')->name('export-pdf-detail');
    Route::get('/export/excel/{nomor_penerimaan}', 'exportDetailExcel')->name('export-detail-excel');
   });
   
Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group(function () {
    Route::get('/laporan', 'laporan')->name('laporan');
    Route::get('/laporan/{nomor_pengeluaran}/detail','detailLaporan')->name('detail-laporan');
    Route::get('/export/pdf', 'exportPdf')->name('export-pdf');
    Route::get('/export/excel', 'exportExcel')->name('export-excel');
    Route::get('/export/pdf/{nomor_pengeluaran}', 'exportPdfDetail')->name('export-pdf-detail');
    Route::get('/export/excel/{nomor_pengeluaran}', 'exportDetailExcel')->name('export-detail-excel');

        });
    });

});

});