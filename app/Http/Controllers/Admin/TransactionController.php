<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load customer dan product biar query efisien
        $transactions = Transaction::with(['customer', 'product'])
            ->latest()
            ->paginate(10);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get(); // Hanya produk yang ada stok

        return view('admin.transactions.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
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
            'customer_id' => $request->customer_id,
            'product_id' => $request->product_id,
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
