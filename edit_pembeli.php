<?php
require "fungsi.php";

$id_pembeli = $_GET["id_pembeli"];
$edit = tampil("SELECT * FROM pembeli WHERE id_pembeli=$id_pembeli");

if (isset($_POST["rubah"])) {
    if (edit_pembeli($_POST) > 0) {
        echo "<script>
                alert('Data pembeli berhasil dirubah');
                document.location.href = 'data_pembeli.php';
              </script>";
    } else {
        echo "<script>
                alert('Data pembeli gagal dirubah');
                document.location.href = 'data_pembeli.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Edit Data Pembeli</h3>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <?php foreach ($edit as $row): ?>
                        <input type="hidden" name="id_pembeli" value="<?= $row['id_pembeli']; ?>">

                        <div class="mb-3">
                            <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                            <input type="text" name="nama_pembeli" id="nama_pembeli"
                                value="<?= $row['nama_pembeli']; ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No HP</label>
                            <input type="text" name="no_hp" id="no_hp"
                                value="<?= $row['no_hp']; ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" required><?= $row['alamat']; ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="data_pembeli.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="rubah" class="btn btn-success">Simpan Perubahan</button>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</body>

</html>