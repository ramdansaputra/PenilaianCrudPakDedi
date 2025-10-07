<?php
require "fungsi.php";
session_start();

if (!isset($_SESSION["login"]) || ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "super_admin")) {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Admin atau Super Admin yang boleh membuka halaman ini.');
            history.back();
          </script>";
    exit;
}

if (!isset($_GET['id_barang'])) {
    header("Location: data_barang.php");
    exit;
}

$id = $_GET['id_barang'];
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id")[0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h1 class="mb-4">Detail Barang</h1>

        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><?= $barang['nama_barang']; ?></h5>
                <p><strong>Harga:</strong> Rp<?= number_format($barang['harga'], 0, ',', '.'); ?></p>
                <p><strong>Stok:</strong> <?= $barang['stok']; ?></p>

                <div class="mt-3">
                    <a href="edit_barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus_barang.php?id_barang=<?= $barang['id_barang']; ?>"
                        class="btn btn-danger"
                        onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                    <a href="data_barang.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>