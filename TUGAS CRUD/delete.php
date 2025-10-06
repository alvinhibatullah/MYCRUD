<?php
include_once("config.php");


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tbl_mahasiswa WHERE id=$id");
}

if ($sql) {
    header("Location: read.php?status=sukses_hapus");
} else {
    header("Location: read.php?status=gagal_hapus");
}
exit;
?>