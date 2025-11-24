<?php include'koneksi.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">
      <div class="container">
        <a class="navbar-brand" href="#">UMKM Olla</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <!-- <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li> -->
            <li class="nav-item"><a class="nav-link" href="index.php">Data UMKM</a></li>
            <li class="nav-item"><a class="nav-link" href="produk.php">Data Produk</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4">
      <h3>Daftar UMKM Olla</h3> 
      <a href="tambah_umkm.php" class="btn btn-danger mb-3">+ Tambah Data UMKM</a>

      <div class="table-responsive">
        <table class="table table-bordered table-striped">
        <thead>
      
          <tr>
            <th>No</th>
            <th>Nama Toko</th>
            <th>Pemilik</th>
            <th>Alamat</th>
            <th>Opsi</th>
          </tr>
       </thead>
       <tbody>
        <?php
        $query="SELECT * FROM tabel_umkm";
        $result=mysqli_query($koneksi,$query);
        $no=1;
        while ($data=mysqli_fetch_array($result)){
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama_usaha']; ?></td>
            <td><?php echo $data['pemilik']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td>
              <a href="hapus_umkm.php?id=<?php echo $data['id_umkm']; ?>" class="btn btn-danger btn-sm">hapus</a>
            </td>
         </tr>
        <?php
        }
        ?>
          </tbody>
      </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>