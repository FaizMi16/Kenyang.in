<?php
session_start();
$id_produk = $_GET['id'];

if (isset($_SESSION['keranjang'][$id_produk])) {
    $_SESSION['keranjang'][$id_produk] += 1;
} else {
    $_SESSION['keranjang'][$id_produk] = 1;
}

// Ubah tujuannya agar langsung masuk ke menu keranjang di index
echo "<script>alert('Menu masuk keranjang!'); window.location='index.php?menu=keranjang';</script>";
?>