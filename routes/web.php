<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route untuk user yang belum login: menampilkan dan memproses halaman login.
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Route yang hanya bisa diakses setelah user berhasil login.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/home', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Semua role yang login boleh melihat daftar produk.
    Route::resource('products', ProductController::class)->only(['index']);

    // Route khusus admin untuk mengelola kategori, produk, dan user.
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class)->except(['index']);
        Route::resource('users', UserController::class);
    });

    // Route transaksi stok hanya untuk admin dan staff inventory.
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/stock', [StockTransactionController::class, 'index'])->name('stock.index');
        Route::post('/stock', [StockTransactionController::class, 'store'])->name('stock.store');
    });

    // Route laporan stok hanya untuk admin dan owner.
    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/stock-in', [ReportController::class, 'stockIn'])->name('reports.stock-in');
        Route::get('/reports/stock-out', [ReportController::class, 'stockOut'])->name('reports.stock-out');
    });
});
