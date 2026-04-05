<?php

use App\Http\Controllers\KeuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KeuanganController::class, 'index']);
Route::post('/', [KeuanganController::class, 'store']);

Route::get('/tambah', [KeuanganController::class, 'create']);
Route::get('/transaksi', [KeuanganController::class, 'transaksi']);
Route::get('/edit/{id}', [KeuanganController::class, 'edit']);
Route::get('/bank', [KeuanganController::class, 'bank']);

Route::put('/edit/{id}', [KeuanganController::class, 'update']);
// Tambahkan ini di web.php
Route::delete('/delete/{id}', [KeuanganController::class, 'destroy']);