<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Manajemen Stock</a>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Data Stock</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Stock</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nama Stock</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM stock ORDER BY id_stock DESC";
                    $query = mysqli_query($koneksi, $sql);

                    if(mysqli_num_rows($query) > 0){
                        while($row = mysqli_fetch_assoc($query)){
                            echo "<tr>";
                            echo "<td>".$row['id_stock']."</td>";
                            echo "<td>".$row['nama_stock']."</td>";
                            echo "<td>".$row['jumlah_stock']."</td>";
                            echo "<td>Rp ".number_format($row['harga'],0,",",".")."</td>";
                            echo "<td>
                                    <a href='ubah.php?id=".$row['id_stock']."' class='btn btn-warning btn-sm'>Ubah</a>
                                    <a href='hapus.php?id=".$row['id_stock']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Belum ada data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
