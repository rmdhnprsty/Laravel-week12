<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5" style="background-color: #f8f9fa;">

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">Edit Produk</h3>
            </div>
            <div class="card-body">
                
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf 
                    @method('PUT') <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ $product->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Toko</label>
                        <input type="text" name="toko" class="form-control" value="{{ $product->toko }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Stok Barang</label>
                        <input type="number" name="stok" class="form-control" value="{{ $product->stok }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </form>

            </div>
        </div>
    </div>

</body>
</html>