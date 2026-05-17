<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Staf & Admin</h4>
    <a href="index.php?menu=tambah_staf" class="btn btn-primary btn-sm">+ Tambah Staf</a>
</div>

<div class="card border-0 shadow-sm p-3">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th><th>Nama Lengkap</th><th>Username</th><th>Jabatan</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $q = mysqli_query($koneksi, "SELECT * FROM staff");
            while($d = mysqli_fetch_assoc($q)){
            ?>
            <tr class="align-middle">
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_staff']; ?></td>
                <td><span class="badge bg-secondary"><?php echo $d['username']; ?></span></td>
                <td>
                    <?php echo ($d['role'] == 'admin') ? '<span class="text-danger fw-bold">Admin</span>' : '<span class="text-primary">Staff</span>'; ?>
                </td>
                <td>
                    <a href="index.php?menu=edit_staf&id=<?php echo $d['id_staff']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_staf.php?id=<?php echo $d['id_staff']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus staf ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>