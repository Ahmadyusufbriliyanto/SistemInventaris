<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Auth (tidak perlu login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Route Admin (harus login + role admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ItemController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/barang', [ItemController::class, 'dataBarang'])->name('barang.index');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/next-code', [ItemController::class, 'getNextCode'])->name('items.next-code');
    Route::get('/categories', [ItemController::class, 'getCategories'])->name('categories.index');
    Route::post('/categories', [ItemController::class, 'storeCategory'])->name('categories.store');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transaksi.store');
    Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transaksi.destroy');
});

// Route User (harus login + role user)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/inventaris', [ItemController::class, 'userIndex'])->name('index');
});
