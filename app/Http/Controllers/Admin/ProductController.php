<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
// Hapus 'use Storage' karena kita pakai cara manual (unlink)

class ProductController extends Controller
{
    // MENAMPILKAN DAFTAR PRODUK
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // FORM TAMBAH PRODUK
    public function create()
    {
        return view('admin.products.create');
    }

    // PROSES SIMPAN DATA (STORE) - VERSI MANUAL FOLDER
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'      => 'required|min:3',
            'price'     => 'required|numeric',
            'stock'     => 'required|numeric',
            'unit'      => 'required',
            'category'  => 'required',
            'image'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable'
        ]);

        // 2. Upload Gambar (Langsung ke public/uploads/products)
        $imageName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Bikin nama unik: waktu_namaasli.jpg
            $imageName = time() . '_' . $file->getClientOriginalName(); 
            
            // Pindahkan file
            $file->move(public_path('uploads/products'), $imageName);
        }

        // 3. Simpan ke Database
        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
            'category'    => $request->category,
            'description' => $request->description,
            'image'       => $imageName // Simpan nama filenya saja
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Data Berhasil Disimpan!');
    }

    // FORM EDIT PRODUK
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // PROSES UPDATE DATA - VERSI MANUAL FOLDER
    public function update(Request $request, Product $product)
    {
        // 1. Validasi
        $request->validate([
            'name'      => 'required|min:3',
            'price'     => 'required|numeric',
            'stock'     => 'required|numeric',
            'unit'      => 'required',
            'category'  => 'required',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Cek apakah user upload gambar baru?
        if ($request->hasFile('image')) {
            
            // Hapus gambar lama dulu (pakai unlink)
            $oldImagePath = public_path('uploads/products/' . $product->image);
            if ($product->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Upload gambar baru
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $imageName);
            
            // Update database
            $product->update(['image' => $imageName]);
        }

        // 3. Update data tulisan lainnya
        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
            'category'    => $request->category,
            'description' => $request->description
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Data Berhasil Diupdate!');
    }

    // HAPUS DATA - VERSI MANUAL FOLDER
    public function destroy(Product $product)
    {
        // Hapus gambar fisiknya di folder uploads
        $imagePath = public_path('uploads/products/' . $product->image);
        
        if ($product->image && file_exists($imagePath)) {
            unlink($imagePath);
        }

        // Hapus data di database
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Data Berhasil Dihapus!');
    }
    
    // MENAMPILKAN DETAIL
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}