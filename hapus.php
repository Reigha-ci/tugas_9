<?php
include 'koneksi.php';

$id = $_GET['id'];
$sql = "DELETE FROM stock WHERE id_stock=$id";
mysqli_query($koneksi, $sql);

echo "<script>alert('Data berhasil dihapus');window.location='index.php';</script>";
?>
