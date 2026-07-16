<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DashboardController;

// Halaman dashboard utama LabaJajan
Route::get('/', [DashboardController::class, 'index']); 

// Rute CRUD untuk modul-modul LabaJajan
Route::resource('bahan-baku', BahanBakuController::class);
Route::resource('produk', ProdukController::class);
Route::resource('produksi', ProduksiController::class);
Route::resource('penjualan', PenjualanController::class);
Route::delete('/produksi/{id}', [ProduksiController::class, 'destroy'])->name('produksi.destroy');