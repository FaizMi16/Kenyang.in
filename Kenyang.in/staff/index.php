<?php
session_start();
// Pastikan hanya staff yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    // Jika bukan staff (misal admin), kita arahkan atau beri peringatan
    // Tapi untuk praktek ini, pastikan login sebagai staff dulu
}
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard - Kenyang.in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> Kenyang.in STAFF</a>
    <div class="navbar-nav">
      <a class="nav-link" href="index.php?menu=stok_masuk">Input Stok Masuk</a>
      <a class="nav-link" href="index.php?menu=produk">Lihat Menu</a>
      <a class="nav-link text-warning" href="../admin/logout.php">Keluar</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <?php
    if (isset($_GET['menu'])) {
        $menu = $_GET['menu'];
        if ($menu == "stok_masuk") {
            include "stok_masuk.php";
        } elseif ($menu == "produk") {
            // Staff hanya bisa melihat, tidak bisa edit/hapus (sesuai video)
            include "lihat_produk.php";
        }
    } else {
        ?>
        <div class="alert alert-primary">
            <h4>Selamat Bekerja, Staff!</h4>
            <p>Hari ini kita pastikan semua pelanggan Kenyang.in mendapatkan stok makanan terbaik.</p>
        </div>
        <?php
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>