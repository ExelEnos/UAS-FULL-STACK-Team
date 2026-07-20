<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BiayaOperasionalController;
use App\Http\Controllers\DashboardController;

// Halaman dashboard utama LabaJajan
Route::get('/', [DashboardController::class, 'index']); 

// Rute CRUD untuk modul-modul LabaJajan
Route::resource('bahan-baku', BahanBakuController::class);
Route::resource('produk', ProdukController::class);
Route::resource('produksi', ProduksiController::class)->except(['show', 'edit']);
Route::resource('penjualan', PenjualanController::class)->except(['show', 'edit']);
Route::resource('biaya-operasional', BiayaOperasionalController::class)->only(['index', 'store', 'update', 'destroy']);