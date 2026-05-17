<?php
session_start();

// Ambil ID produk yang mau dihapus dari URL
$id = $_GET['id'];

// Cek apakah item tersebut ada di dalam session keranjang
if (isset($_SESSION['keranjang'][$id])) {
    // Hapus item dari session
    unset($_SESSION['keranjang'][$id]);
}

// Kembalikan halaman ke keranjang belanja yang ada di dalam index.php
echo "<script>alert('Menu berhasil dihapus dari keranjang!'); window.location='index.php?menu=keranjang';</script>";
?>