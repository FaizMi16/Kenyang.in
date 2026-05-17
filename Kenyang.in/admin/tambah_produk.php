<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "gambar/".$foto);
    $q = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok, gambar, kategori) VALUES ('$nama','$harga','$stok','$foto','$kategori')");
    
    if($q){ echo "<script>alert('Produk Disimpan!'); window.location='index.php?menu=produk';</script>"; }
}
?>
<div class="col-md-6">
    <h4>Tambah Menu Baru</h4>
    <div class="card p-4 border-0 shadow-sm">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3"><label>Nama Menu</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Harga</label><input type="number" name="harga" class="form-control" required></div>
            <div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                    <option value="cemilan">Cemilan</option>
                </select>
            </div>
            <div class="mb-3"><label>Foto Produk</label><input type="file" name="foto" class="form-control" required></div>
            <button name="simpan" class="btn btn-primary">Simpan Menu</button>
        </form>
    </div>
</div>