<?php
require "fungsi.php";

if (isset($_POST["kirim"])) {
    if (tambah_pembelian($_POST) > 0) {
        echo "
        <script>
            alert('Data pembelian berhasil ditambahkan');
            document.location.href = 'data_pembelian.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data pembelian gagal ditambahkan');
            document.location.href = 'data_pembelian.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Tambah Data Pembelian</h3>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="id_pembeli" class="form-label">Nama Pembeli</label>
                        <select name="id_pembeli" id="id_pembeli" class="form-select" required>
                            <option value="">-- Pilih Pembeli --</option>
                            <?php
                            $pembeli = tampil("SELECT * FROM pembeli");
                            foreach ($pembeli as $pb) {
                                echo "<option value='{$pb['id_pembeli']}'>{$pb['nama_pembeli']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Nama Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $barang = tampil("SELECT * FROM barang");
                            foreach ($barang as $brg) {
                                echo "<option value='{$brg['id_barang']}'>{$brg['nama_barang']} - Rp{$brg['harga']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jml_beli" class="form-label">Jumlah Beli</label>
                        <input type="number" name="jml_beli" id="jml_beli" class="form-control" min="1" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="data_pembelian.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" name="kirim" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>