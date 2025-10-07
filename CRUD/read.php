<?php
include_once("config.php");
$result = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tampil Data Mahasiswa</title>
</head>
<body>
<h2>Tampil Data Mahasiswa</h2>
<a href="create.php">Tambah Data</a><br/><br/>


<table border="1">
    <tr>
        <th>ID</th>
        <th>Kelompok</th>
        <th>Nama Lengkap</th>
        <th>NIM</th>
        <th>Nomor Kontak</th>
        <th>Email</th>
        <th>Program Studi</th>
        <th>Aksi</th>
    </tr>


    <?php
    while ($user_data = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>".$user_data['id']."</td>";
        echo "<td>".$user_data['kelompok']."</td>";
        echo "<td>".$user_data['nama_lengkap']."</td>";
        echo "<td>".$user_data['nim']."</td>";
        echo "<td>".$user_data['nomor_kontak']."</td>";
        echo "<td>".$user_data['email']."</td>";
        echo "<td>".$user_data['program_studi']."</td>";
        echo "<td><a href='update.php?id=$user_data[id]'>Ubah</a> | <a href='delete.php?id=$user_data[id]'>Hapus</a></td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>