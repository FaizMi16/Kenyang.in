<?php
$id = $_GET['id'];
$ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
$row = mysqli_fetch_assoc($ambil);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    
    $nama_foto = $_FILES['foto']['name'];
    $lokasi = $_FILES['foto']['tmp_name'];

    // Jika user mengupload foto baru
    if (!empty($lokasi)) {
        // Hapus foto lama agar folder tidak penuh
        if (file_exists("gambar/".$row['gambar'])) {
            unlink("gambar/".$row['gambar']);
        }
        // Upload foto baru
        move_uploaded_file($lokasi, "gambar/$nama_foto");
        $query = mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', gambar='$nama_foto', kategori='$kategori' WHERE id_produk='$id'");
    } else {
        // Jika foto tidak diubah, tetap update data lainnya
        $query = mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', kategori='$kategori' WHERE id_produk='$id'");
    }

    if ($query) {
        echo "<script>alert('Data Produk Berhasil Diperbarui!'); window.location='index.php?menu=produk';</script>";
    }
}
?>

<h4>Edit Produk</h4>
<div class="card p-4 shadow-sm border-0">
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="<?php echo $row['nama_produk']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="makanan" <?php if($row['kategori'] == 'makanan') echo 'selected'; ?>>Makanan</option>
                <option value="minuman" <?php if($row['kategori'] == 'minuman') echo 'selected'; ?>>Minuman</option>
                <option value="cemilan" <?php if($row['kategori'] == 'cemilan') echo 'selected'; ?>>Cemilan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Foto Saat Ini</label><br>
            <img src="gambar/<?php echo $row['gambar']; ?>" width="120" class="mb-2 rounded shadow-sm border">
            <input type="file" name="foto" class="form-control">
            <small class="text-muted">*Kosongkan jika tidak ingin mengganti foto</small>
        </div>
        <div class="mt-3">
            <button type="submit" name="update" class="btn btn-warning">Update Produk</button>
            <a href="index.php?menu=produk" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>