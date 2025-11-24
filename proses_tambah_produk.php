<?php 
include 'koneksi.php';
$nama_usaha = $_POST['nama_produk'];
$pemilik = $_POST['kategori'];
$alamat = $_POST['harga'];
$alamat = $_POST['stok'];
$query="INSERT INTO tabel_produk (nama_produk, kategori, harga, stok) VALUES ('$nama_produk', '$kategori', '$harga', '$stok')";
if (mysqli_query($koneksi, $query)){
    header("location:index.php");    
}
else{
    echo "Gagal: " . mysqli_error($koneksi);
}
?>