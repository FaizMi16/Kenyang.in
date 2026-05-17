<?php
session_start();
include "../koneksi.php";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $captcha = $_POST['captcha'];

    if ($captcha != $_SESSION['captcha_code']) {
        echo "<script>alert('Kode Keamanan Salah!'); window.location='login.php';</script>";
    } else {
        $ambil = mysqli_query($koneksi, "SELECT * FROM staff WHERE username='$user' AND password='$pass'");
        if (mysqli_num_rows($ambil) == 1) {
            $akun = mysqli_fetch_assoc($ambil);
            if ($akun['role'] == "admin") {
                $_SESSION['admin'] = $akun;
                echo "<script>alert('Halo Admin!'); window.location='index.php';</script>";
            } else {
                $_SESSION['staff'] = $akun;
                echo "<script>alert('Halo Staff!'); window.location='../staff/index.php';</script>";
            }
        } else {
            echo "<script>alert('Gagal! Cek User & Password'); window.location='login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Kenyang.in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 card p-4 shadow border-0">
            <h3 class="text-center mb-4">Login Admin</h3>
            <form method="POST">
                <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3">
                    <label>Kode Keamanan</label><br>
                    <img src="captcha.php" class="mb-2 rounded">
                    <input type="text" name="captcha" class="form-control" placeholder="Input angka di atas" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="login" class="btn btn-danger">Masuk</button>
                    <a href="../index.php" class="btn btn-outline-secondary">Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>