<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // MENAMPILKAN DAFTAR SUPPLIER
    public function index()
    {
        // Ambil data terbaru, 10 per halaman
        $suppliers = Supplier::latest()->paginate(10);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.suppliers.create');
    }

    // PROSES SIMPAN
    public function store(Request $request)
    {
        // 1. Validasi Input (Biar datanya gak asal-asalan)
        $request->validate([
            'company_name'   => 'required|min:3',
            'contact_person' => 'required',
            'phone'          => 'required|numeric', // Wajib angka
            'email'          => 'nullable|email',   // Boleh kosong, tapi kalau diisi harus format email
            'region'         => 'required',
            'address'        => 'required',
            'bank_name'      => 'nullable',
            'bank_number'    => 'nullable',
            'is_active'      => 'required|boolean'
        ]);

        // 2. Simpan ke Database (Karena nama field di Form = Database, bisa langsung create all)
        Supplier::create($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier Berhasil Ditambahkan!');
    }

    // FORM EDIT
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    // PROSES UPDATE
    public function update(Request $request, Supplier $supplier)
    {
        // 1. Validasi
        $request->validate([
            'company_name'   => 'required|min:3',
            'contact_person' => 'required',
            'phone'          => 'required|numeric',
            'email'          => 'nullable|email',
            'region'         => 'required',
            'address'        => 'required',
            'bank_name'      => 'nullable',
            'bank_number'    => 'nullable',
            'is_active'      => 'required|boolean'
        ]);

        // 2. Update Data
        $supplier->update($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Data Supplier Berhasil Diupdate!');
    }

    // HAPUS DATA
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier Berhasil Dihapus!');
    }
    
    // MENAMPILKAN DETAIL SUPPLIER
    public function show(Supplier $supplier)
    {
        return view('admin.suppliers.show', compact('supplier'));
    }
}