@extends('layouts.main') @section('content')

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Daftar Produk</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ $message }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="py-3 ps-4">ID</th>
                        <th class="py-3">Nama Produk</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Toko</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3">Deskripsi</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        
                        <td><span class="badge bg-info text-dark">{{ $product->toko }}</span></td>
                        <td><span class="badge bg-secondary">{{ $product->stok }}</span></td>

                        <td class="text-muted small">{{ Str::limit($product->description, 30) }}</td>
                        
                        <td class="text-center">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm text-dark fw-bold">Edit</a>
                            
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin mau hapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    @if($products->isEmpty())
        <div class="text-center py-5 text-muted">
            <p>Belum ada data produk.</p>
        </div>
    @endif

</div>
@endsection