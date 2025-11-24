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

    <div class="container mt-5 text-center">

      <div class="mb-4">
      <h1 class="display-5 fw-bold">Selamat Datang</h1>
      <p class="lead mb-0">di sistem Manajemen UMKM dan Produk </p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-12">
      <img src="https://i.pinimg.com/1200x/73/27/a7/7327a76a23a05f09a339a9dcdf36ed8f.jpg" class="img-fluid rounded-4 shadow-sm mt-4" alt="Banner UMKM" >
        </div>
      </div>

      <div class="mb-5">
        <p></p>
        <p class="lead fst-italic">mari dukung produk lokal dan kuatkan ketahanan pangan kita</p>
            
      <div class="d-flex justify-content-center gap-3">
        <a class="btn btn-danger btn-lg px-4 gap-3"  href="umkm.php">Kelola UMKM</a>
        <a class="btn btn-outline-danger btn-lg px-4 gap-3"  href="produk.php">Kelola Produk</a>
    </div>
</div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>