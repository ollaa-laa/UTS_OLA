<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <form action="proses_tambah.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Toko</label>
            <input type="text" class="form-control" name="nama_usaha">
         </div>

         <div class="mb-3">
            <label class="form-label">Nama Pemilik</label>
            <input type="text" class="form-control" name="pemilik">
         </div>

         <div class="mb-3">
            <label class="form-label">alamat</label>
            <textarea class="form-control" name="alamat" rows="3"></textarea>
         </div>

         <button type="submit" class="btn btn-primary">Simpan</button>
       </form>
   </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>