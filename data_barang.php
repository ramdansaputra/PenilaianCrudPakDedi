<?php
require "fungsi.php";
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "inventory" && $_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Admin, Inventory, atau Super Admin yang boleh membuka halaman ini.');
            history.back();
          </script>";
    exit;
}

if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $barang = tampil("SELECT * FROM barang WHERE nama_barang LIKE '%$keyword%'");
} else {
    $barang = tampil("SELECT * FROM barang");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Cihuy Market</title>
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
        <h1 class="mb-4">Data Tabel Barang</h1>

        <!-- Tombol tambah hanya untuk super_admin -->
        <?php if ($_SESSION["role"] === "super_admin"): ?>
            <a href="tambah_barang.php" class="btn btn-primary mb-3">+ Tambah Barang</a>
        <?php elseif ($_SESSION["role"] === "inventory"): ?>
            <span class="badge bg-info mb-3">Mode Inventory: hanya bisa menambah stok barang</span>
        <?php elseif ($_SESSION["role"] === "admin"): ?>
            <span class="badge bg-secondary mb-3">Mode Admin: hanya bisa melihat data</span>
        <?php endif; ?>

        <!-- Form pencarian -->
        <form action="" method="get" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="keyword" class="form-control" placeholder="Cari nama..."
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
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($barang as $rows): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $rows['nama_barang']; ?></td>
                            <td>Rp<?= number_format($rows['harga'], 0, ',', '.'); ?></td>
                            <td><?= $rows['stok']; ?></td>
                            <td>
                                <?php if ($_SESSION["role"] === "super_admin" || $_SESSION["role"] === "admin"): ?>
                                    <a href="detail_barang.php?id_barang=<?= $rows['id_barang']; ?>" class="btn btn-info btn-sm">Detail</a>
                                <?php elseif ($_SESSION["role"] === "inventory"): ?>
                                    <a href="tambah_stok.php?id_barang=<?= $rows['id_barang']; ?>" class="btn btn-success btn-sm">+ Stok</a>
                                <?php endif; ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>