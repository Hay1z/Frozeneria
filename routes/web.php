<?php

use App\Http\Controllers\BantuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BarangController::class, 'index']);
Route::resource('barang', BarangController::class);
Route::resource('kategori', KategoriController::class);
Route::get('/bantuan', [BantuanController::class, 'index']);