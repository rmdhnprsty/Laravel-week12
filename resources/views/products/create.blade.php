<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Tambah Barang Baru</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf  <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga (Angka)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label>Nama Toko</label>
                        <input type="text" name="toko" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Stok Barang</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan Barang</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>