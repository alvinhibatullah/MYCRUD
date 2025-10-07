<?php 
include_once("config.php"); 

if (!isset($_GET['id']) && !isset($_POST['Proses_Update'])) {
    header("Location: read.php");
    exit;
}
if (isset($_POST['Proses_Update'])) {
    $id_update = mysqli_real_escape_string($koneksi, $_POST['id']);
    $kelompok = mysqli_real_escape_string($koneksi, $_POST['kelompok']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nomor_kontak = mysqli_real_escape_string($koneksi, $_POST['nomor_kontak']);
    $program_studi = mysqli_real_escape_string($koneksi, $_POST['program_studi']);

    $sql_update = "UPDATE tbl_mahasiswa SET kelompok='$kelompok', nama_lengkap='$nama_lengkap', nim='$nim', email='$email', nomor_kontak='$nomor_kontak', program_studi='$program_studi' WHERE id='$id_update'";
    
    if (mysqli_query($koneksi, $sql_update)) {
        header("Location: read.php?status=sukses_update");
    } else {
        header("Location: read.php?status=gagal_update");
    }
    exit;
}


$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql_select = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa WHERE id='$id'");
$data = mysqli_fetch_array($sql_select);

if (!$data) {
    header("Location: read.php?status=datanotfound");
    exit;
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Mahasiswa</title>
</head>
<body>
    <h1>Ubah Data Mahasiswa</h1>
    
    <form action="update.php" method="post">
        <table border="0" cellpadding="5">
            <tr>
                <td>Masukkan Kelompok</td>
                <td><input type="text" name="kelompok" value="<?php echo htmlspecialchars($data['kelompok']); ?>" required></td>
            </tr>
            <tr>
                <td>Masukkan Nama Lengkap</td>
                <td><input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required></td>
            </tr>
            <tr>
                <td>Masukkan NIM</td>
                <td><input type="text" name="nim" value="<?php echo htmlspecialchars($data['nim']); ?>" required></td>
            </tr>
            <tr>
                <td>Masukkan Nomor Kontak</td>
                <td><input type="text" name="nomor_kontak" value="<?php echo htmlspecialchars($data['nomor_kontak']); ?>"></td>
            </tr>
            <tr>
                <td>Masukkan Email</td>
                <td><input type="text" name="email" value="<?php echo htmlspecialchars($data['email']); ?>"></td>
            </tr>
            <tr>
                <td>Masukkan Program Studi</td>
                <td><input type="text" name="program_studi" value="<?php echo htmlspecialchars($data['program_studi']); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                    <input type="submit" name="Proses_Update" value="Ubah Data">
                </td>
            </tr>
        </table>
    </form>
    <p><a href="read.php">Batal dan Kembali</a></p>
</body>
</html>