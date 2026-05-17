<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Produk Restoran</h4>
    <a href="index.php?menu=tambah_produk" class="btn btn-primary btn-sm">+ Tambah Produk</a>
</div>

<div class="card border-0 shadow-sm p-3">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM produk");
            while($d = mysqli_fetch_assoc($q)){
            ?>
            <tr class="align-middle">
                <td><img src="gambar/<?php echo $d['gambar']; ?>" width="60" class="rounded"></td>
                <td><?php echo $d['nama_produk']; ?></td>
                <td><span class="badge bg-info text-dark"><?php echo $d['kategori']; ?></span></td>
                <td>Rp <?php echo number_format($d['harga']); ?></td>
                <td><?php echo $d['stok']; ?></td>
                <td>
                    <a href="index.php?menu=edit_produk&id=<?php echo $d['id_produk']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_produk.php?id=<?php echo $d['id_produk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus menu ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>