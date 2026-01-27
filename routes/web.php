<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Wajib ada
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SupplierController;

use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Public)

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Halaman Depan (Public)
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- GRUP KHUSUS ADMIN ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Produk (Admin Only)
    Route::resource('products', ProductController::class)->middleware('admin');

    // CRUD Supplier (Admin Only)
    Route::resource('suppliers', SupplierController::class)->middleware('admin');



    // CRUD Transaction
    Route::resource('transactions', TransactionController::class);

    // CRUD User (Admin Only)
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->middleware('admin');
});

// --- ROUTE LOGOUT (TARUH DI LUAR GRUP ADMIN) ---
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
