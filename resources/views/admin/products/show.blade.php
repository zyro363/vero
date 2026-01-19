@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detail Produk: {{ $product->name }}</h6>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        @if($product->image)
                            <img src="{{ asset('uploads/products/' . $product->image) }}" class="img-fluid rounded shadow-sm border" alt="{{ $product->name }}">
                        @else
                            <div class="alert alert-warning">Tidak ada gambar produk</div>
                        @endif
                    </div>

                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">Nama Produk</th>
                                <td>: <strong>{{ $product->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td class="text-success">: Rp {{ number_format($product->price, 0, ',', '.') }} / {{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: 
                                    <span class="badge badge-primary text-uppercase">{{ $product->category }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Stok Tersedia</th>
                                <td>: {{ $product->stock }} {{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>: {{ $product->description ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate Pada</th>
                                <td>: {{ $product->updated_at->format('d M Y, H:i') }} WIB</td>
                            </tr>
                        </table>

                        <hr>
                        <div class="mt-3">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection