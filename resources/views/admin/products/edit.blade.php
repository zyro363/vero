@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Produk Buah</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Buah</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="unit" class="form-control">
                            <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                            <option value="pcs" {{ $product->unit == 'pcs' ? 'selected' : '' }}>Pcs / Buah</option>
                            <option value="pack" {{ $product->unit == 'pack' ? 'selected' : '' }}>Pack / Bungkus</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control">
                            <option value="lokal" {{ $product->category == 'lokal' ? 'selected' : '' }}>Buah Lokal</option>
                            <option value="impor" {{ $product->category == 'impor' ? 'selected' : '' }}>Buah Impor</option>
                            <option value="paket" {{ $product->category == 'paket' ? 'selected' : '' }}>Paket Parsel</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Gambar Produk (Biarkan kosong jika tidak diganti)</label>
                <input type="file" name="image" class="form-control p-1">
                <small class="text-muted">Gambar saat ini:</small><br>
                @if($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}" width="100" class="mt-2 rounded border">
                @endif
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection