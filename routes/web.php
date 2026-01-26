<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Wajib ada
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Public)
Route::get('/', function () {
    return view('welcome');
});

// --- GRUP KHUSUS ADMIN ---
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard (Panggil Controller, jangan function kosong biar datanya muncul)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Produk
    Route::resource('products', ProductController::class);

    // CRUD Supplier
    Route::resource('suppliers', SupplierController::class);

    // CRUD Customer
    Route::resource('customers', CustomerController::class);

    // CRUD Transaction
    Route::resource('transactions', TransactionController::class);
});

// --- ROUTE LOGOUT (TARUH DI LUAR GRUP ADMIN) ---
// Supaya namanya tetap 'logout', bukan 'admin.logout'
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Halaman Depan (Public) - SEKARANG PANGGIL CONTROLLER
Route::get('/', [HomeController::class, 'index'])->name('home');
