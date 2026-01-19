@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0 text-gray-800">Detail Supplier</h1>
            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Perusahaan</h6>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 40px;">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                
                <h4 class="font-weight-bold text-dark">{{ $supplier->company_name }}</h4>
                <p class="text-muted mb-1">{{ $supplier->region }}</p>
                
                <div class="mb-3">
                    @if($supplier->is_active)
                        <span class="badge badge-success px-3 py-2">Status: Aktif</span>
                    @else
                        <span class="badge badge-danger px-3 py-2">Status: Non-Aktif</span>
                    @endif
                </div>

                <hr>
                
                <div class="text-left">
                    <h6 class="font-weight-bold small text-uppercase text-gray-500">Contact Person (PIC)</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3 text-primary"><i class="fas fa-user-tie fa-lg"></i></div>
                        <div>
                            <div class="font-weight-bold">{{ $supplier->contact_person }}</div>
                            <div class="small text-muted">Sales / Penanggung Jawab</div>
                        </div>
                    </div>

                    <h6 class="font-weight-bold small text-uppercase text-gray-500">Kontak Cepat</h6>
                    <div class="d-flex align-items-center mb-2">
                        <div class="mr-3 text-success"><i class="fab fa-whatsapp fa-lg"></i></div>
                        <div>
                            <a href="https://wa.me/{{ $supplier->phone }}" target="_blank" class="text-dark font-weight-bold">{{ $supplier->phone }}</a>
                        </div>
                    </div>
                    @if($supplier->email)
                    <div class="d-flex align-items-center">
                        <div class="mr-3 text-danger"><i class="fas fa-envelope fa-lg"></i></div>
                        <div>{{ $supplier->email }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detail Alamat</h6>
            </div>
            <div class="card-body">
                <div class="media">
                    <div class="mr-3 text-gray-400"><i class="fas fa-map-marker-alt fa-2x"></i></div>
                    <div class="media-body">
                        <h6 class="mt-0 font-weight-bold text-dark">Alamat Gudang / Kantor</h6>
                        <p class="mb-0">{{ $supplier->address }}</p>
                        <small class="text-muted">Wilayah: {{ $supplier->region }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4 border-bottom-warning">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Data Pembayaran (Bank)</h6>
            </div>
            <div class="card-body">
                @if($supplier->bank_name && $supplier->bank_number)
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <i class="fas fa-money-check-alt fa-3x text-gray-300"></i>
                        </div>
                        <div class="col">
                            <h5 class="font-weight-bold text-dark mb-1">{{ $supplier->bank_number }}</h5>
                            <p class="mb-0">Bank: <strong>{{ strtoupper($supplier->bank_name) }}</strong></p>
                            <small class="text-muted">Atas Nama: {{ $supplier->company_name }} / {{ $supplier->contact_person }}</small>
                        </div>
                        <div class="col-auto">
                            <button onclick="navigator.clipboard.writeText('{{ $supplier->bank_number }}')" class="btn btn-sm btn-light border" title="Salin Rekening">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                @else
                    <div class="alert alert-light border text-center mb-0">
                        <i class="fas fa-info-circle text-muted"></i> Belum ada data rekening bank.
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-block">
                    <i class="fas fa-edit"></i> Edit Data Supplier Ini
                </a>
            </div>
        </div>
    </div>
</div>
@endsection