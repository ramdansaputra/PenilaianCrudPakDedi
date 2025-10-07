<?php
require "fungsi.php";

$id_pembelian = $_GET["id_pembelian"];
$edit = tampil("SELECT * FROM pembelian WHERE id_pembelian=$id_pembelian");

// Ambil data pembeli & barang untuk pilihan dropdown
$pembeli = tampil("SELECT * FROM pembeli");
$barang = tampil("SELECT * FROM barang");

if (isset($_POST["rubah"])) {
    if (edit_pembelian($_POST) > 0) {
        echo "<script>
                alert('Data pembelian berhasil dirubah');
                document.location.href = 'data_pembelian.php';
              </script>";
    } else {
        echo "<script>
                alert('Data pembelian gagal dirubah');
                document.location.href = 'data_pembelian.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Edit Data Pembelian</h3>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <?php foreach ($edit as $row): ?>
                        <input type="hidden" name="id_pembelian" value="<?= $row['id_pembelian']; ?>">

                        <div class="mb-3">
                            <label for="id_pembeli" class="form-label">Pembeli</label>
                            <select name="id_pembeli" id="id_pembeli" class="form-control" required>
                                <option value="">-- Pilih Pembeli --</option>
                                <?php foreach ($pembeli as $p): ?>
                                    <option value="<?= $p['id_pembeli']; ?>"
                                        <?= $p['id_pembeli'] == $row['id_pembeli'] ? 'selected' : ''; ?>>
                                        <?= $p['nama_pembeli']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_barang" class="form-label">Barang</label>
                            <select name="id_barang" id="id_barang" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php foreach ($barang as $b): ?>
                                    <option value="<?= $b['id_barang']; ?>"
                                        <?= $b['id_barang'] == $row['id_barang'] ? 'selected' : ''; ?>>
                                        <?= $b['nama_barang']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="total" class="form-label">Total</label>
                            <input type="number" name="total" id="total"
                                value="<?= $row['total']; ?>" class="form-control" required>

                        </div>

                        <div class="mb-3">
                            <label for="tgl_pembelian" class="form-label">Tanggal Pembelian</label>
                            <input type="date" name="tgl_pembelian" id="tgl_pembelian"
                                value="<?= $row['tgl_pembelian']; ?>" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="data_pembelian.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="rubah" class="btn btn-success">Simpan Perubahan</button>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>
        </div>
    </div>
</body>

</html>