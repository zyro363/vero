@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Supplier: {{ $supplier->company_name }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 border-right">
                    <h6 class="font-weight-bold text-secondary mb-3">Identitas Supplier</h6>
                    
                    <div class="form-group">
                        <label>Nama Perusahaan / Toko</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $supplier->company_name }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Kontak (Sales/PIC)</label>
                        <input type="text" name="contact_person" class="form-control" value="{{ $supplier->contact_person }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No HP / WA</label>
                                <input type="number" name="phone" class="form-control" value="{{ $supplier->phone }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Supplier</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ $supplier->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $supplier->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="font-weight-bold text-secondary mb-3">Lokasi & Keuangan</h6>
                    
                    <div class="form-group">
                        <label>Wilayah / Kota</label>
                        <input type="text" name="region" class="form-control" value="{{ $supplier->region }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ $supplier->address }}</textarea>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama Bank</label>
                                <input type="text" name="bank_name" class="form-control" value="{{ $supplier->bank_name }}">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nomor Rekening</label>
                                <input type="number" name="bank_number" class="form-control" value="{{ $supplier->bank_number }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-success">Update Data</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection