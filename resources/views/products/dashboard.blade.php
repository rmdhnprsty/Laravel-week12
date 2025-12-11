@extends('layouts.main')

@section('content')

<style>
    /* Banner Atas (Hero Section) */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Gradasi Ungu */
        color: white;
        padding: 60px 20px;
        border-radius: 0 0 50px 50px; /* Lengkungan bawah */
        margin-bottom: 40px;
        box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
        text-align: center;
    }

    /* Kartu Produk */
    .card-product {
        border: none;
        border-radius: 15px;
        background: white;
        transition: all 0.3s ease; /* Animasi halus */
        overflow: hidden;
    }

    /* Efek Hover (Saat mouse nempel) */
    .card-product:hover {
        transform: translateY(-8px); /* Naik ke atas */
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    /* Kotak Gambar Dummy */
    .img-placeholder {
        height: 180px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #dee2e6;
        position: relative;
    }

    /* Badge Toko (Melayang di kiri atas gambar) */
    .badge-toko {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(255, 255, 255, 0.9);
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
        color: #667eea;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Badge Stok (Melayang di kanan atas gambar) */
    .badge-stok {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 3px 8px;
        border-radius: 8px;
        font-size: 0.7rem;
    }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="fw-bold display-5 mb-3">Selamat Datang di Tokoku!</h1>
        <p class="lead mb-4 opacity-75">Temukan barang kebutuhanmu dengan harga terbaik.</p>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                    <input type="text" class="form-control border-0 px-4" placeholder="Cari barang...">
                    <button class="btn btn-warning fw-bold text-dark px-4">Cari</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark border-start border-4 border-primary ps-3">Rekomendasi Produk</h3>
    </div>

    <div class="row g-4">
        
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 card-product shadow-sm">
                
                <div class="img-placeholder">
                    <i class="bi bi-box-seam"></i> <div class="badge-toko">
                        <i class="bi bi-shop me-1"></i> {{ $product->toko }}
                    </div>

                    <div class="badge-stok">
                        Stok: {{ $product->stok }}
                    </div>
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark text-truncate">{{ $product->name }}</h5>
                    
                    <p class="text-muted small mb-3 flex-grow-1">
                        {{ Str::limit($product->description, 40) }}
                    </p>

                    <h4 class="text-primary fw-bold mb-3">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h4>

                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold btn-sm">
                        Detail Produk
                    </button>
                </div>

            </div>
        </div>
        @endforeach
        </div>

    @if($products->isEmpty())
        <div class="text-center py-5">
            <div class="display-1 text-muted opacity-25 mb-3">
                <i class="bi bi-emoji-frown"></i>
            </div>
            <h4 class="text-muted">Belum ada produk yang dijual.</h4>
            <p>Silakan login sebagai Admin untuk menambah produk.</p>
        </div>
    @endif

</div>

@endsection