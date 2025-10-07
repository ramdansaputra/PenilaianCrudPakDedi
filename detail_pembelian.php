<?php
require "fungsi.php";

if (!isset($_GET['id_pembelian'])) {
    header("Location: data_pembelian.php");
    exit;
}

$id = $_GET['id_pembelian'];

$pembelian = tampil("
    SELECT pembelian.*, pembeli.nama_pembeli, barang.nama_barang, barang.harga 
    FROM pembelian
    JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
    JOIN barang ON pembelian.id_barang = barang.id_barang
    WHERE pembelian.id_pembelian = $id
")[0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h1 class="mb-4">Detail Pembelian</h1>

        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Pembelian #<?= $pembelian['id_pembelian']; ?></h5>
                <p><strong>Nama Pembeli:</strong> <?= $pembelian['nama_pembeli']; ?></p>
                <p><strong>Nama Barang:</strong> <?= $pembelian['nama_barang']; ?></p>
                <p><strong>Harga Satuan:</strong> Rp<?= number_format($pembelian['harga'], 0, ',', '.'); ?></p>
                <p><strong>Jumlah Beli:</strong> <?= $pembelian['jml_beli']; ?></p>
                <p><strong>Total:</strong> Rp<?= number_format($pembelian['total'], 0, ',', '.'); ?></p>
                <p><strong>Tanggal Pembelian:</strong> <?= $pembelian['tgl_pembelian']; ?></p>

                <div class="mt-3">
                    <a href="data_pembelian.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>