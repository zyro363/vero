<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Query dasar
        $query = Transaction::with(['user', 'product.supplier', 'supplier']);

        // Jika bukan admin, hanya ambil transaksi sendiri
        if (\Illuminate\Support\Facades\Auth::user()->role !== 'admin') {
            $query->where('user_id', \Illuminate\Support\Facades\Auth::id());
        }

        $transactions = $query->latest()->paginate(10);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil hanya user dengan rule 'user' (pelanggan), atau semua user
        $users = User::where('role', 'user')->get();
        $products = Product::where('stock', '>', 0)->get();
        $suppliers = Supplier::all();

        return view('admin.transactions.create', compact('users', 'products', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Jika user bukan admin, otomatis pakai ID sendiri
        if (\Illuminate\Support\Facades\Auth::user()->role !== 'admin') {
            $request->merge(['user_id' => \Illuminate\Support\Facades\Auth::id()]);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Cek stok cukup gak
        if ($product->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi! Stok saat ini: ' . $product->stock])
                ->withInput();
        }

        // Hitung total harga otomatis
        $totalPrice = $product->price * $request->quantity;

        // Simpan Transaksi
        Transaction::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'supplier_id' => $request->supplier_id, // Simpan supplier_id
            'quantity' => $request->quantity,
            'total_price' => $totalPrice
        ]);

        // Kurangi Stok Produk
        $product->decrement('stock', $request->quantity);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Kembalikan stok jika transaksi dihapus (opsional, tapi good practice)
        $transaction->product->increment('stock', $transaction->quantity);

        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi dihapus (Stok dikembalikan).');
    }
}
