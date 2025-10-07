<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "mycrud";

$koneksi = mysqli_connect($host, $username, $password, $db_name);

    if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}
?>