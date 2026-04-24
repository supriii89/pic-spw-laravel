<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Pastikan import ini benar jalurnya
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\TransaksiController;
Use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\laporanController;


// --- ROUTE UNTUK PRODUK ---
// Tambahkan ini biar bisa diakses /api/produk
Route::get('/produk', [ProdukController::class, 'index']);
Route::post('/produk', [ProdukController::class, 'store']);
Route::get('/produk/{id}', [ProdukController::class, 'show']);
Route::put('/produk/{id}', [ProdukController::class, 'update']);
Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);

// --- ROUTE UNTUK TRANSAKSI ---
// Tambahkan baris ini di grup transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);
Route::put('/transaksi/{id}', [TransaksiController::class, 'update']);
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);

// Route Protected (Harus Login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('produk', ProdukController::class);
    Route::apiResource('tranksaksi', TransaksiController::class);
    });

// Route Public (Bisa diakses tanpa login)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);



// Jalur untuk mengambil data laporan
Route::get('/detailtransaksi/laporan', [laporanController::class, 'index']);


