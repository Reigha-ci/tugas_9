<?php
$host = "localhost";
$user = "xirpl1-29"; // ganti jika ada user lain
$pass = "0084625452";     // ganti jika ada password
$db   = "db_xirpl1-29_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
