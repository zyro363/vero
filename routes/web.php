<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController; 

// Halaman Depan (Public)
Route::get('/', function () {
    return view('welcome');
});

// --- GRUP KHUSUS ADMIN ---
Route::prefix('admin')->name('admin.')->group(function () {
    
    //Dashboard Admin
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    //CRUD Produk
    Route::resource('products', ProductController::class);

    //crud supplier
    Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class);
});