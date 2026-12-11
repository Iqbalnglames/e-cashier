<?php

use App\Http\Controllers\APi\CategoryController;
use App\Http\Controllers\APi\MemberController;
use App\Http\Controllers\APi\ProductController;
use App\Http\Controllers\APi\TrackingController;
use App\Http\Controllers\APi\TransactionController;
use App\Http\Controllers\Api\WhatsAppController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', fn(Request $request) => $request->user());

    Route::post('/whatsapp/send', [WhatsAppController::class, 'send']);

    Route::get('ringkasan', [TransactionController::class, 'index']);
    Route::get('data-produk', [ProductController::class, 'index']);
    Route::get('data-kategori', [CategoryController::class, 'index']);
    Route::post('tambah-kategori', [CategoryController::class, 'store']);
    Route::get('detail-kategori/{category}', [CategoryController::class, 'edit']);
    Route::put('update-kategori/{category}', [CategoryController::class, 'update']);
    Route::delete('hapus-kategori/{category}', [CategoryController::class, 'destroy']);
    Route::get('data-produk', [ProductController::class, 'index']);
    Route::get('detail-produk/{product}', [ProductController::class, 'edit']);
    Route::put('update-produk/{product}', [ProductController::class, 'update']);
    Route::delete('hapus-produk/{product}', [ProductController::class, 'destroy']);
    Route::post('tambah-produk', [ProductController::class, 'store']);

    Route::post('transaksi', [TransactionController::class, 'store']);
    Route::put('transaksi/{transaction}', [TransactionController::class, 'update']);
    Route::get('riwayat-transaksi', [TransactionController::class, 'history']);
    Route::put('update-status/{transaction}', [TrackingController::class, 'update_status']);

    Route::post('upload-qris', [ProductController::class, 'qris_upload']);
    Route::get('show-qris', [ProductController::class, 'qris_show']);
    Route::get('show-qris/{qris}', [ProductController::class, 'qris_detail']);

    Route::post('tambah-member', [MemberController::class, 'store']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::get('tracking-transaksi/{invoice}', [TrackingController::class, 'track_order']);
