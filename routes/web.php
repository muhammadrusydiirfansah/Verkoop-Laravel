<?php

use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\PublicConsignmentController;
use App\Http\Controllers\PublicScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/produk', [PublicProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [PublicProductController::class, 'show'])->name('products.show');
Route::get('/jadwal-penjaga', [PublicScheduleController::class, 'index'])->name('schedules.index');
Route::get('/alur-penitipan', [PublicConsignmentController::class, 'index'])->name('consignment.index');
