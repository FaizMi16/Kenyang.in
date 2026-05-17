<h4>Status Stok Menu</h4>
<table class="table table-hover bg-white shadow-sm">
    <thead class="table-primary">
        <tr>
            <th>Menu</th>
            <th>Kategori</th>
            <th>Sisa Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM produk");
        while ($row = mysqli_fetch_array($query)) {
            // Logika sederhana untuk status stok
            $status = ($row['stok'] < 5) ? "<span class='badge bg-danger'>Hampir Habis</span>" : "<span class='badge bg-success'>Aman</span>";
        ?>
        <tr>
            <td><?php echo $row['nama_produk']; ?></td>
            <td><?php echo $row['kategori']; ?></td>
            <td><strong><?php echo $row['stok']; ?></strong></td>
            <td><?php echo $status; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>