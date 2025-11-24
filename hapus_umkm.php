<?php
include 'koneksi.php';
$id= $_GET['id'];
$query= "DELETE FROM tabel_umkm WHERE id_umkm = '$id'";
if(mysqli_query($koneksi, $query)){
    header("location:index.php");    
}
else{
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>