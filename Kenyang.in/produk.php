<?php
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Menu Kenyang.in</h3>
    <div class="btn-group shadow-sm">
        <a href="index.php" class="btn btn-sm <?php echo ($kategori == 'semua') ? 'btn-danger' : 'btn-outline-danger'; ?>">Semua</a>
        <a href="index.php?kategori=makanan" class="btn btn-sm <?php echo ($kategori == 'makanan') ? 'btn-danger' : 'btn-outline-danger'; ?>">Makanan</a>
        <a href="index.php?kategori=minuman" class="btn btn-sm <?php echo ($kategori == 'minuman') ? 'btn-danger' : 'btn-outline-danger'; ?>">Minuman</a>
        <a href="index.php?kategori=cemilan" class="btn btn-sm <?php echo ($kategori == 'cemilan') ? 'btn-danger' : 'btn-outline-danger'; ?>">Cemilan</a>
    </div>
</div>

<div class="row">
    <?php
    $sql = ($kategori == "semua") ? "SELECT * FROM produk" : "SELECT * FROM produk WHERE kategori = '$kategori'";
    $query = mysqli_query($koneksi, $sql);
    if(mysqli_num_rows($query) == 0) { echo "<div class='text-center mt-5'><h5>Belum ada menu di kategori ini.</h5></div>"; }
    while ($data = mysqli_fetch_array($query)) { ?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <img src="admin/gambar/<?php echo $data['gambar']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h5 class="fw-bold"><?php echo $data['nama_produk']; ?></h5>
                <p class="text-success fw-bold">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>
                <a href="beli.php?id=<?php echo $data['id_produk']; ?>" class="btn btn-danger w-100">Pesan Sekarang</a>
            </div>
        </div>
    </div>
    <?php } ?>
</div>