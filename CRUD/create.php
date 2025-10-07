<?php
include_once("config.php");

if (isset($_POST['Proses_Submit'])) {
    $kelompok = mysqli_real_escape_string($koneksi, $_POST['kelompok']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nomor_kontak = mysqli_real_escape_string($koneksi, $_POST['nomor_kontak']);
    $program_studi = mysqli_real_escape_string($koneksi, $_POST['program_studi']);

    $sql = "INSERT INTO tbl_mahasiswa (kelompok, nama_lengkap, nim, email, nomor_kontak, program_studi) VALUES ('$kelompok', '$nama_lengkap', '$nim', '$email', '$nomor_kontak', '$program_studi')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: read.php?status=sukses_tambah");
    } else {
        header("Location: read.php?status=gagal_tambah");
    }
    exit;
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>
    
    <form action="create.php" method="post">
        <table border="0" cellpadding="5">
            <tr>
                <td>Masukkan Kelompok</td>
                <td><input type="text" name="kelompok" required></td>
            </tr>
            <tr>
                <td>Masukkan Nama Lengkap</td>
                <td><input type="text" name="nama_lengkap" required></td>
            </tr>
            <tr>
                <td>Masukkan NIM</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Masukkan Nomor Kontak</td>
                <td><input type="text" name="nomor_kontak"></td>
            </tr>
            <tr>
                <td>Masukkan Email</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>
                <td>Masukkan Program Studi</td>
                <td><input type="text" name="program_studi" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="Proses_Submit" value="Tambah Data"></td>
            </tr>
        </table>
    </form>
    <p><a href="read.php">Kembali ke Daftar</a></p>
</body>
</html>