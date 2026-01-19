<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Pastikan baris ini ada!
use App\Models\Product;
use App\Models\Supplier;

class DashboardController extends Controller
{
    // Tambahkan (Request $request) untuk menangkap inputan
    public function index(Request $request)
    {
        // 1. Ambil pilihan 'limit' dari user. Kalau tidak milih, default-nya 5.
        $limit = $request->input('limit', 5);

        // 2. Ambil Statistik (Total)
        $total_products = Product::count();
        $total_suppliers = Supplier::count();

        // 3. Ambil Data Terbaru sesuai Limit yang dipilih
        // take($limit) artinya: ambil sebanyak jumlah $limit
        $recent_products = Product::latest()->take($limit)->get();
        $recent_suppliers = Supplier::latest()->take($limit)->get();

        // 4. Kirim semua ke view, termasuk variabel $limit biar dropdown tau posisi terakhir
        return view('admin.dashboard', compact(
            'total_products', 
            'total_suppliers', 
            'recent_products', 
            'recent_suppliers',
            'limit'
        ));
    }
}