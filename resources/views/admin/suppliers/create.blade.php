@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Supplier Baru</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 border-right">
                    <h6 class="font-weight-bold text-secondary mb-3">Identitas Supplier</h6>
                    
                    <div class="form-group">
                        <label>Nama Perusahaan / Toko <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control" placeholder="Contoh: PT. Segar Jaya" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Kontak (Sales/PIC) <span class="text-danger">*</span></label>
                        <input type="text" name="contact_person" class="form-control" placeholder="Contoh: Mas Budi" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No HP / WA <span class="text-danger">*</span></label>
                                <input type="number" name="phone" class="form-control" placeholder="0812..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email (Opsional)</label>
                                <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Supplier</label>
                        <select name="is_active" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif (Blacklist)</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="font-weight-bold text-secondary mb-3">Lokasi & Keuangan</h6>
                    
                    <div class="form-group">
                        <label>Wilayah / Kota <span class="text-danger">*</span></label>
                        <input type="text" name="region" class="form-control" placeholder="Contoh: Padang Panjang" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>

                    <hr>
                    <small class="text-muted d-block mb-2">Info Rekening (Untuk Pembayaran)</small>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama Bank</label>
                                <input type="text" name="bank_name" class="form-control" placeholder="BCA">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nomor Rekening</label>
                                <input type="number" name="bank_number" class="form-control" placeholder="1234xxx">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">Simpan Supplier</button>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection