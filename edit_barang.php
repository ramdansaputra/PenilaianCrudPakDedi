<?php
require "fungsi.php";

$id_barang = $_GET["id_barang"];
$edit = tampil("SELECT * FROM barang WHERE id_barang=$id_barang");

if (isset($_POST["rubah"])) {
    if (edit_barang($_POST) > 0) {
        echo "<script>
                alert('Data berhasil dirubah');
                document.location.href = 'data_barang.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal dirubah');
                document.location.href = 'data_barang.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Edit Data Barang</h3>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <?php foreach ($edit as $row): ?>
                        <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang"
                                value="<?= $row['nama_barang']; ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" name="harga" id="harga"
                                value="<?= $row['harga']; ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" name="stok" id="stok"
                                value="<?= $row['stok']; ?>" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="data_barang.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="rubah" class="btn btn-success">Simpan Perubahan</button>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>