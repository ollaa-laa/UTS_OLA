<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3>Tambah Barang Jualan</h3>

        <form action="proses_tambah_produk.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
         </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="Makanan">Makanan</option>
                <option value="Minuman">minuman</option>
                <option value="Fashion">sembako</option>
                <option value="Skincare">Batik</option>
                <option value="Elektronik">Kebaya</option>
           </select>
         </div>

         <div class="mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-danger">Simpan Produk</button>
        <a href="produk.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
    
</body>
</html>