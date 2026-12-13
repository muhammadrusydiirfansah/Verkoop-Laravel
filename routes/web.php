<?php

use App\Http\Controllers\PublicProductController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::get('/produk', [PublicProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [PublicProductController::class, 'show'])->name('products.show');
