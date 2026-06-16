<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DimPelangganController;
use App\Http\Controllers\DimProdukController;
use App\Http\Controllers\DimWaktuController;
use App\Http\Controllers\FactPenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Dimensi Produk
Route::get('produk', [DimProdukController::class, 'index'])->name('produk.index');
Route::get('produk/create', [DimProdukController::class, 'create'])->name('produk.create');
Route::post('produk', [DimProdukController::class, 'store'])->name('produk.store');
Route::get('produk/{produk}/edit', [DimProdukController::class, 'edit'])->name('produk.edit');
Route::put('produk/{produk}', [DimProdukController::class, 'update'])->name('produk.update');
Route::delete('produk/{produk}', [DimProdukController::class, 'destroy'])->name('produk.destroy');

// CRUD Dimensi Pelanggan
Route::get('pelanggan', [DimPelangganController::class, 'index'])->name('pelanggan.index');
Route::get('pelanggan/create', [DimPelangganController::class, 'create'])->name('pelanggan.create');
Route::post('pelanggan', [DimPelangganController::class, 'store'])->name('pelanggan.store');
Route::get('pelanggan/{pelanggan}/edit', [DimPelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('pelanggan/{pelanggan}', [DimPelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('pelanggan/{pelanggan}', [DimPelangganController::class, 'destroy'])->name('pelanggan.destroy');

// Dimensi Waktu (create data hari + hapus)
Route::get('waktu', [DimWaktuController::class, 'index'])->name('waktu.index');
Route::get('waktu/create', [DimWaktuController::class, 'create'])->name('waktu.create');
Route::post('waktu', [DimWaktuController::class, 'store'])->name('waktu.store');
Route::delete('waktu/{waktu}', [DimWaktuController::class, 'destroy'])->name('waktu.destroy');

// CRUD Tabel Fakta Penjualan
Route::get('fakta', [FactPenjualanController::class, 'index'])->name('fakta.index');
Route::get('fakta/create', [FactPenjualanController::class, 'create'])->name('fakta.create');
Route::post('fakta', [FactPenjualanController::class, 'store'])->name('fakta.store');
Route::get('fakta/{fakta}/edit', [FactPenjualanController::class, 'edit'])->name('fakta.edit');
Route::put('fakta/{fakta}', [FactPenjualanController::class, 'update'])->name('fakta.update');
Route::delete('fakta/{fakta}', [FactPenjualanController::class, 'destroy'])->name('fakta.destroy');
