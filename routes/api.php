<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\WargaAuthController;
use App\Http\Controllers\API\PemasanganBaruController;
use App\Http\Controllers\API\PembayaranController;
use App\Http\Controllers\API\PengaduanWargaController;
use App\Http\Controllers\API\PemberitahuanController;

// Route untuk login warga (tanpa auth)
Route::post('/warga/login', [WargaAuthController::class, 'login']);
// Pengajuan Pemasangan Baru (Tanpa Auth) 
Route::post('/pengajuan/pemasangan-baru', [PemasanganBaruController::class, 'store']);
Route::post('/pengajuan/cek-status', [PemasanganBaruController::class, 'checkStatus']);


// Route yang memerlukan autentikasi (harus login dulu)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/warga/logout', [WargaAuthController::class, 'logout']);
    Route::get('/warga/profile', [WargaAuthController::class, 'profile']);
    Route::put('/warga/profile', [WargaAuthController::class, 'updateProfile']);

    // Pembayaran & Tagihan
    Route::get('/tagihan', [PembayaranController::class, 'index']);
    Route::get('/tagihan/{id}', [PembayaranController::class, 'show']);
    Route::get('/pembayaran/history', [PembayaranController::class, 'history']);

    //pengaduan
    Route::get('/pengaduan', [PengaduanWargaController::class, 'index']);
    Route::post('/pengaduan', [PengaduanWargaController::class, 'store']);
    Route::get('/pengaduan/{id}', [PengaduanWargaController::class, 'show']);
    Route::delete('/pengaduan/{id}', [PengaduanWargaController::class, 'destroy']); 
    //Badge notifikasi pengaduan
    Route::get('/pengaduan-unread-count', [PengaduanWargaController::class, 'getUnreadCount']);
    Route::post('/pengaduan/{id}/mark-as-read', [PengaduanWargaController::class, 'markAsRead']);

    //pemberitahuan
    Route::get('/pemberitahuan/unread-count', [PemberitahuanController::class, 'getUnreadCount']);
    Route::get('/pemberitahuan', [PemberitahuanController::class, 'index']);
    Route::get('/pemberitahuan/{id}', [PemberitahuanController::class, 'show']);
    Route::post('/pemberitahuan/{id}/dibaca', [PemberitahuanController::class, 'markAsRead']);
    Route::post('/pemberitahuan/{id}/hide', [PemberitahuanController::class, 'hide']); 
});

