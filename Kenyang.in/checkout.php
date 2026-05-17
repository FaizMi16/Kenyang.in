<?php
session_start();
include "koneksi.php";

// Jika keranjang kosong, tidak boleh checkout
if (!isset($_SESSION["keranjang"]) || empty($_SESSION["keranjang"])) {
    echo "<script>alert('Keranjang kosong, silakan pesan dulu!'); window.location='index.php';</script>";
    exit();
}

if (isset($_POST["checkout"])) {
    $nama_pelanggan = $_POST['nama'];
    $tanggal = date("Y-m-d");
    $total_belanja = $_POST['total'];

    // 1. Simpan ke tabel transaksi_keluar (Induk)
    mysqli_query($koneksi, "INSERT INTO transaksi_keluar (tanggal, nama_pelanggan, total_bayar) 
    VALUES ('$tanggal', '$nama_pelanggan', '$total_belanja')");
    
    // Ambil ID transaksi terakhir
    $id_transaksi_baru = mysqli_insert_id($koneksi);

    // 2. Simpan ke detail_keluar & KURANGI STOK (Anak)
    foreach ($_SESSION["keranjang"] as $id_produk => $jumlah) {
        // Ambil data produk untuk hitung subtotal
        $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
        $data = mysqli_fetch_assoc($ambil);
        $subtotal = $data['harga'] * $jumlah;

        // Simpan detail
        mysqli_query($koneksi, "INSERT INTO detail_keluar (id_transaksi_keluar, id_produk, jumlah, subtotal) 
        VALUES ('$id_transaksi_baru', '$id_produk', '$jumlah', '$subtotal')");

        // POTONG STOK OTOMATIS
        mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
    }

    // 3. Kosongkan keranjang
    unset($_SESSION["keranjang"]);

    echo "<script>alert('Pemesanan Berhasil! Terima kasih, $nama_pelanggan.'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Checkout - Kenyang.in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h4>Konfirmasi Pesanan</h4>
                        <hr>
                        <form method="post">
                            <div class="mb-3">
                                <label>Nama Lengkap Pelanggan</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama kamu..." required>
                            </div>
                            
                            <?php 
                            $total = 0;
                            foreach ($_SESSION["keranjang"] as $id_p => $jml) {
                                $q = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id_produk='$id_p'");
                                $h = mysqli_fetch_assoc($q);
                                $total += ($h['harga'] * $jml);
                            }
                            ?>
                            <input type="hidden" name="total" value="<?php echo $total; ?>">

                            <div class="alert alert-info">
                                Total yang harus dibayar: <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                            </div>

                            <button type="submit" name="checkout" class="btn btn-success w-100 py-2 fw-bold">Pesan & Bayar Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>