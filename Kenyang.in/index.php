<?php
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kenyang.in - Pesan Yuk!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Kenyang.in</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="index.php?menu=keranjang"><i class="bi bi-cart"></i> Keranjang</a>
      <a class="nav-link" href="admin/login.php"><i class="bi bi-person-lock"></i> Login</a>
    </div>
  </div>
</nav>

<div class="container" style="min-height: 80vh;">
    <?php 
    if (isset($_GET['menu'])) {
        $menu = $_GET['menu'];
        if ($menu == "keranjang") { include "keranjang.php"; }
        elseif ($menu == "checkout") { include "checkout.php"; }
    } else {
        include "home.php";
        include "produk.php";
    }
    ?>
</div>

<footer class="text-center py-4 mt-5 text-muted border-top bg-white">
    <p>&copy; 2026 Kenyang.in - Semangat Faiz!</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>