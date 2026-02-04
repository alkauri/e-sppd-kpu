<?php

use Illuminate\Support\Facades\Route;
// Import Controller PDF (Penting biar kodenya kenal siapa itu PdfController)
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return view('welcome');
});

// 👇 INI BARIS BARU YANG KITA TAMBAHKAN 👇
Route::get('/cetak-sppd/{id}', [PdfController::class, 'cetak'])->name('cetak_sppd');

Route::get('/cetak-kwitansi/{id}', [PdfController::class, 'kwitansi'])->name('cetak_kwitansi');
