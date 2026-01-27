@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi</h6>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Transaksi Baru
        </a>
    </div>
    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        @if(auth()->user()->role === 'admin')
                        <th>Pelanggan</th>
                        @endif
                        <th>Supplier</th>
                        <th>Produk</th>
                        <th>Jumlah(Buah)</th>
                        <th>Total Harga</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        @if(auth()->user()->role === 'admin')
                        <td>
                            @if($transaction->user)
                            {{ $transaction->user->name }}
                            @else
                            <span class="text-muted">User Dihapus</span>
                            @endif
                        </td>
                        @endif
                        <td>
                            @if($transaction->supplier)
                            {{ $transaction->supplier->company_name }}
                            @elseif($transaction->product && $transaction->product->supplier)
                            <span class="text-muted" title="Supplier dari Produk">{{ $transaction->product->supplier->company_name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($transaction->product)
                            {{ $transaction->product->name }}
                            @else
                            <span class="text-danger">Produk Dihapus</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $transaction->quantity }}</td>
                        <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td>
                            <form onsubmit="return confirm('Batalkan transaksi ini? Stok akan dikembalikan.');"
                                action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fas fa-trash"></i> Batal
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection