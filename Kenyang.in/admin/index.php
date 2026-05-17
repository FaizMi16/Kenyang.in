<?php
session_start();
include "../koneksi.php";

// Proteksi: Jika belum login admin, lempar ke login.php
if (!isset($_SESSION['admin'])) {
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Kenyang.in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Kenyang.in <span class="badge bg-danger">ADMIN</span></a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="index.php?menu=produk">Kelola Produk</a>
      <a class="nav-link" href="index.php?menu=staf">Kelola Staf</a>
      <a class="nav-link text-warning fw-bold" href="logout.php">Keluar</a>
    </div>
  </div>
</nav>

<div class="container mt-4" style="min-height: 80vh;">
    <?php
    if (isset($_GET['menu'])) {
        $menu = $_GET['menu'];
        if ($menu == "produk") { include "tampil_produk.php"; }
        elseif ($menu == "staf") { include "tampil_staf.php"; }
        elseif ($menu == "tambah_produk") { include "tambah_produk.php"; }
        elseif ($menu == "edit_produk") { include "edit_produk.php"; }
        elseif ($menu == "tambah_staf") { include "tambah_staf.php"; }
        elseif ($menu == "edit_staf") { include "edit_staf.php"; }
    } else {
        // Tampilan awal dashboard admin
        echo "<div class='p-5 mb-4 bg-white rounded-3 shadow-sm'>
                <h2>Selamat Datang, Admin Faiz!</h2>
                <p>Silakan pilih menu di atas untuk mengelola database restoran kamu.</p>
              </div>";
    }
    ?>
</div>

<footer class="text-center py-4 mt-5 text-muted bg-white border-top">
    <p>&copy; 2026 Panel Kendali Kenyang.in</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>