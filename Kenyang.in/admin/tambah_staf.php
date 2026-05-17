<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $q = mysqli_query($koneksi, "INSERT INTO staff (nama_staff, username, password, role) VALUES ('$nama','$user','$pass','$role')");
    if($q){ echo "<script>alert('Staf Berhasil Ditambahkan!'); window.location='index.php?menu=staf';</script>"; }
}
?>
<div class="col-md-6">
    <h4>Input Karyawan Baru</h4>
    <div class="card p-4 border-0 shadow-sm">
        <form method="POST">
            <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
            <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3">
                <label>Jabatan</label>
                <select name="role" class="form-select">
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button name="simpan" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
</div>