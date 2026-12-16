<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\PublicConsignmentController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\PublicScheduleController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::patch('/categories/{category}/status', [CategoryController::class, 'toggleStatus'])
            ->name('categories.status');
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::patch('/partners/{partner}/status', [PartnerController::class, 'toggleStatus'])
            ->name('partners.status');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});

Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/produk', [PublicProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [PublicProductController::class, 'show'])->name('products.show');
Route::get('/jadwal-penjaga', [PublicScheduleController::class, 'index'])->name('schedules.index');
Route::get('/alur-penitipan', [PublicConsignmentController::class, 'index'])->name('consignment.index');
