<?php
include "koneksi.php";
?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-cart4 text-danger"></i> Pesanan Kamu</h3>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali Belanja
            </a>
        </div>
        
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_belanja = 0;
                if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                        $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
                        $pecah = mysqli_fetch_assoc($ambil);
                        $subtotal = $pecah["harga"] * $jumlah;
                        ?>
                        <tr>
                            <td><?php echo $pecah['nama_produk']; ?></td>
                            <td>Rp <?php echo number_format($pecah['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $jumlah; ?></td>
                            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <a href="hapus_keranjang.php?id=<?php echo $id_produk; ?>" class="btn btn-outline-danger btn-sm">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php
                        $total_belanja += $subtotal;
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-4'>Wah, keranjang kamu masih kosong nih!</td></tr>";
                }
                ?>
            </tbody>
            <?php if ($total_belanja > 0): ?>
            <tfoot class="table-group-divider">
                <tr>
                    <th colspan="3" class="text-end py-3">Total Yang Harus Dibayar:</th>
                    <th class="text-danger py-3">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></th>
                    <th></th>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>

        <?php if ($total_belanja > 0): ?>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="checkout.php" class="btn btn-danger btn-lg px-5 rounded-pill">Selesaikan Pemesanan</a>
        </div>
        <?php endif; ?>
    </div>
</div>