<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <--- Panggil Model Product

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua data buah, urutkan dari yang terbaru
        $products = Product::latest()->get();

        // Kirim data ke view 'welcome'
        return view('welcome', compact('products'));
    }
}