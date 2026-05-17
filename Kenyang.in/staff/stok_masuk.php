<?php
if (isset($_POST['update'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah_masuk = $_POST['jumlah'];
    $id_staff = 1; // Sementara kita set 1, nanti bisa ambil dari SESSION id_staff
    $tanggal = date("Y-m-d");

    // 1. Simpan ke tabel transaksi_masuk (Induk)
    $query_transaksi = mysqli_query($koneksi, "INSERT INTO transaksi_masuk (tanggal, id_staff, total_item) VALUES ('$tanggal', '$id_staff', '$jumlah_masuk')");
    
    // Ambil ID transaksi yang baru saja masuk
    $id_transaksi_baru = mysqli_insert_id($koneksi);

    if ($query_transaksi) {
        // 2. Simpan ke tabel detail_masuk (Anak)
        mysqli_query($koneksi, "INSERT INTO detail_masuk (id_transaksi, id_produk, jumlah) VALUES ('$id_transaksi_baru', '$id_produk', '$jumlah_masuk')");

        // 3. Update stok di tabel produk
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah_masuk WHERE id_produk = '$id_produk'");

        echo "<script>alert('Transaksi Berhasil Dicatat & Stok Ditambah!'); window.location='index.php?menu=stok_masuk';</script>";
    } else {
        echo "<script>alert('Gagal mencatat transaksi!');</script>";
    }
}
?>

<h4>Input Barang Masuk</h4>
<div class="card p-4 shadow-sm">
    <form method="POST">
        <div class="mb-3">
            <label>Pilih Menu Makanan/Minuman</label>
            <select name="id_produk" class="form-control" required>
                <option value="">-- Pilih Menu --</option>
                <?php
                // Mengambil daftar produk dari database
                $produk = mysqli_query($koneksi, "SELECT * FROM produk");
                while ($p = mysqli_fetch_array($produk)) {
                    echo "<option value='".$p['id_produk']."'>".$p['nama_produk']." (Stok Saat Ini: ".$p['stok'].")</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Jumlah Barang Masuk</label>
            <input type="number" name="jumlah" class="form-control" min="1" placeholder="Masukkan jumlah..." required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update Stok</button>
    </form>
</div>

<hr>

<h5>Ringkasan Stok Terbaru</h5>
<table class="table table-sm table-bordered bg-white">
    <thead class="table-light">
        <tr>
            <th>Menu</th>
            <th>Stok Sekarang</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $cek_stok = mysqli_query($koneksi, "SELECT nama_produk, stok FROM produk");
        while ($s = mysqli_fetch_array($cek_stok)) {
            echo "<tr><td>".$s['nama_produk']."</td><td>".$s['stok']."</td></tr>";
        }
        ?>
    </tbody>
</table>