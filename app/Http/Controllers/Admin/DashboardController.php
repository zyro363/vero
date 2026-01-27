<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Pastikan baris ini ada!
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    // Tambahkan (Request $request) untuk menangkap inputan
    public function index(Request $request)
    {
        // 0. Redirect user biasa ke halaman transaksi
        if ($request->user()->role !== 'admin') {
            return redirect()->route('admin.transactions.index');
        }
        // 1. Ambil pilihan 'limit' dari user. Kalau tidak milih, default-nya 5.
        $limit = $request->input('limit', 5);

        // 2. Ambil Statistik (Total)
        $total_products = Product::count();
        $total_suppliers = Supplier::count();
        $total_users = User::count();
        $total_transactions = Transaction::count();

        // 3. Ambil Data Terbaru sesuai Limit yang dipilih
        // take($limit) artinya: ambil sebanyak jumlah $limit
        $recent_products = Product::latest()->take($limit)->get();
        $recent_suppliers = Supplier::latest()->take($limit)->get();
        // Ambil user terbaru yang bukan admin (opsional filter role)
        $recent_users = User::where('role', '!=', 'admin')->latest()->take($limit)->get();
        // Ambil transaksi terbaru
        $recent_transactions = Transaction::with(['user', 'product'])->latest()->take($limit)->get();

        // 4. Kirim semua ke view, termasuk variabel $limit biar dropdown tau posisi terakhir
        return view('admin.dashboard', compact(
            'total_products',
            'total_suppliers',
            'total_users',
            'total_transactions',
            'recent_products',
            'recent_suppliers',
            'recent_users',
            'recent_transactions',
            'limit'
        ));
    }
}
