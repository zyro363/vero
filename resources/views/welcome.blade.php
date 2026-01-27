<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buah Baim - Segar & Hemat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://source.unsplash.com/1600x900/?fruit,market');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .price-tag {
            color: #28a745;
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-lemon me-2"></i>Toko Buah Baim</a>
            <div class="ms-auto">
                @if (Route::has('login'))
                @auth
                <div class="d-flex gap-2">
                    <a href="{{ url('/admin') }}" class="btn btn-light btn-sm fw-bold">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-bold">Logout</button>
                    </form>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-bold">Login</a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm fw-bold text-primary">Daftar</a>
                    @endif
                </div>
                @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="hero-section mt-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Buah Segar Setiap Hari</h1>
            <p class="lead">Kualitas terbaik langsung dari petani untuk kesehatan keluarga Anda.</p>
        </div>
    </div>

    <div class="container py-5" id="katalog">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilihan Buah Segar</h2>
            <p class="text-muted">Stok terbaru hari ini</p>
        </div>

        <div class="row">
            @forelse($products as $product)
            <div class="col-md-3 col-6 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-effect">
                    @if($product->image)
                    <img src="{{ asset('uploads/products/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center card-img-top">
                        <span>No Image</span>
                    </div>
                    @endif

                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">{{ ucfirst($product->category) }}</span>

                        <h5 class="card-title text-dark">{{ $product->name }}</h5>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="price-tag">Rp {{ number_format($product->price) }} <small class="text-muted text-small fw-normal">/ {{ $product->unit }}</small></span>
                        </div>

                        <p class="small text-muted mb-3">
                            <i class="fas fa-info-circle me-1"></i> Kandungan / Deskripsi: <br>
                            {{ Str::limit($product->description, 100) }}
                        </p>

                        @auth
                        @if(auth()->user()->role === 'user')
                        <!-- Jika User Login, Link ke Pembuatan Transaksi (atau keranjang kalau ada nanti) -->
                        <!-- Saat ini arahkan ke WhatsApp admin atau mungkin ke halaman transaksi manual user? -->
                        <!-- Sesuai request 'transaksi auto', mungkin user minta tombol beli langsung? -->
                        <!-- Tapi karena flow transaksi kita ada di Admin Panel (atau halaman dashboard user), saya arahkan ke sana -->
                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-1"></i> Lihat Pesanan Saya
                        </a>
                        <!-- Atau jika ingin simulasi 'Beli', harus ada route khusus.
                                     Tapi sementara kita keep simple: info produk -> user mau beli -> contact admin / login to app -->
                        @else
                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-edit me-1"></i> Kelola (Admin)
                        </a>
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="btn btn-success w-100">
                            <i class="fas fa-sign-in-alt me-1"></i> Login untuk Memesan
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="100" class="mb-3 opacity-50">
                <h4 class="text-muted">Belum ada buah yang dijual saat ini.</h4>
            </div>
            @endforelse
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Toko Buah Baim. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>