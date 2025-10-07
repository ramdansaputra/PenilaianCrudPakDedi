<?php
session_start();
if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "kasir" && $_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Admin, Kasir, atau Super Admin yang boleh membuka halaman ini.');
            window.location.href='data_barang.php';
          </script>";
    exit;
}
require "fungsi.php";

if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $pembelian = tampil("
        SELECT pembelian.*, pembeli.nama_pembeli, barang.nama_barang
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
        WHERE pembeli.nama_pembeli LIKE '%$keyword%' 
           OR barang.nama_barang LIKE '%$keyword%'
    ");
} else {
    $pembelian = tampil("
        SELECT pembelian.*, pembeli.nama_pembeli, barang.nama_barang
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
    ");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>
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
        <h1 class="mb-4">Data Tabel Pembelian</h1>
        <?php if ($_SESSION["role"] === "super_admin" || $_SESSION["role"] === "kasir"): ?>
            <a href="tambah_pembelian.php" class="btn btn-primary mb-3">+ Tambah Pembelian</a>
        <?php else: ?>
            <button class="btn btn-secondary mb-3" disabled>+ Tambah Pembelian (Hanya Kasir & Super Admin)</button>
        <?php endif; ?>

        <form action="" method="get" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="keyword" class="form-control" placeholder="Cari pembeli / barang..."
                    value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
            </div>
            <div class="col-auto">
                <button type="submit" name="cari" class="btn btn-success">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Beli</th>
                        <th>Total</th>
                        <th>Tanggal Pembelian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pembelian)): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($pembelian as $row): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $row['nama_pembeli']; ?></td>
                                <td><?= $row['nama_barang']; ?></td>
                                <td><?= $row['jml_beli']; ?></td>
                                <td>Rp<?= number_format($row['total'], 0, ',', '.'); ?></td>
                                <td><?= $row['tgl_pembelian']; ?></td>
                                <td>
                                    <a href="detail_pembelian.php?id_pembelian=<?= $row['id_pembelian']; ?>" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">Tidak ada data pembelian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>