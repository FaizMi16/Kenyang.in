<?php
include "../koneksi.php";
$id = $_GET['id'];

// Hapus file gambar asli di folder agar tidak penuh
$q_foto = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id_produk='$id'");
$d_foto = mysqli_fetch_assoc($q_foto);
if(file_exists("gambar/".$d_foto['gambar'])){ unlink("gambar/".$d_foto['gambar']); }

mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'");
header("location:index.php?menu=produk");
?>