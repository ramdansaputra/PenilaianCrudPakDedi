<?php
require "fungsi.php";
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "super_admin" && $_SESSION["role"] !== "admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Admin & Super Admin yang boleh mengelola data pembeli.');
             window.location.href='data_barang.php';
          </script>";
}

if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $pembeli = tampil("SELECT * FROM pembeli WHERE nama_pembeli LIKE '%$keyword%'");
} else {
    $pembeli = tampil("SELECT * FROM pembeli");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="data_user.php">CIHUY MARKET</a>
            <div>
                <a class="nav-link d-inline text-white fw-bold" href="data_barang.php">Data Barang</a> |
                <a class="nav-link d-inline text-white fw-bold" href="data_pembeli.php">Data Pembeli</a> |
                <a class="nav-link d-inline text-white fw-bold" href="data_pembelian.php">Data Pembelian</a> |
                <a class="nav-link d-inline text-white fw-bold" href="data_user.php">Data User</a> |
                <a class="nav-link d-inline text-warning fw-bold" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Data Tabel Pembeli</h1>
        <?php if ($_SESSION["role"] === "super_admin"): ?>
            <a href="tambah_pembeli.php" class="btn btn-primary mb-3">+ Tambah Pembeli</a>
        <?php else: ?>
            <button class="btn btn-secondary mb-3" disabled>+ Tambah Pembeli (Hanya Super Admin)</button>
        <?php endif; ?>


        <!-- Form pencarian -->
        <form action="" method="get" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="keyword" class="form-control" placeholder="Cari nama pembeli..."
                    value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
            </div>
            <div class="col-auto">
                <button type="submit" name="cari" class="btn btn-success">Cari</button>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pembeli)): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($pembeli as $row): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $row['nama_pembeli']; ?></td>
                                <td><?= $row['no_hp']; ?></td>
                                <td><?= $row['alamat']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Tidak ada data pembeli.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>