<?php
include "../koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM staff WHERE id_staff='$id'");
header("location:index.php?menu=staf");
?>