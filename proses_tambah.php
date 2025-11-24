<?php 
include 'koneksi.php';
$nama_usaha = $_POST['nama_usaha'];
$pemilik = $_POST['pemilik'];
$alamat = $_POST['alamat'];
$query="INSERT INTO tabel_umkm (nama_usaha, pemilik, alamat) VALUES ('$nama_usaha', '$pemilik', '$alamat')";
if (mysqli_query($koneksi, $query)){
    header("location:index.php");    
}
else{
    echo "Gagal: " . mysqli_error($koneksi);
}
?>