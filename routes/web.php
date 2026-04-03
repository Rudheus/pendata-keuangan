<?php

use App\Http\Controllers\KeuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/', [KeuanganController::class, 'index']);
Route::post('/keuangan', [KeuanganController::class, 'store']);
