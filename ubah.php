<?php include 'koneksi.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT * FROM stock WHERE id_stock=$id";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h3 class="mb-4">Ubah Stock</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Stock</label>
                    <input type="text" name="nama" value="<?= $data['nama_stock']; ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" value="<?= $data['jumlah_stock']; ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" class="form-control" required>
                </div>
                <button type="submit" name="ubah" class="btn btn-warning">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['ubah'])){
    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    $sql = "UPDATE stock SET nama_stock='$nama', jumlah_stock='$jumlah', harga='$harga' WHERE id_stock=$id";
    mysqli_query($koneksi, $sql);

    echo "<script>alert('Data berhasil diubah');window.location='index.php';</script>";
}
?>
</body>
</html>
