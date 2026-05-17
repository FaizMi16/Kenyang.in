<?php
$id = $_GET['id'];
$ambil = mysqli_query($koneksi, "SELECT * FROM staff WHERE id_staff = '$id'");
$row = mysqli_fetch_assoc($ambil);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_staff'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $query = mysqli_query($koneksi, "UPDATE staff SET 
        nama_staff = '$nama', 
        username = '$user', 
        password = '$pass', 
        role = '$role' 
        WHERE id_staff = '$id'");

    if ($query) {
        echo "<script>alert('Data Staf Berhasil Diperbarui!'); window.location='index.php?menu=staf';</script>";
    }
}
?>

<h4>Edit Data Staf</h4>
<div class="card p-4 shadow-sm border-0">
    <form method="POST">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_staff" class="form-control" value="<?php echo $row['nama_staff']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?php echo $row['username']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="text" name="password" class="form-control" value="<?php echo $row['password']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Jabatan (Role)</label>
            <select name="role" class="form-select" required>
                <option value="staff" <?php if($row['role'] == 'staff') echo 'selected'; ?>>Staff</option>
                <option value="admin" <?php if($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
            </select>
        </div>
        <div class="mt-3">
            <button type="submit" name="update" class="btn btn-warning">Perbarui Data</button>
            <a href="index.php?menu=staf" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>