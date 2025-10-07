<?php
session_start();
require "fungsi.php";

// Cek login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Aturan akses berdasarkan role
if ($_SESSION["role"] === "kasir") {
    echo "<script>
            alert('⚠️ Akses ditolak! Kasir tidak boleh membuka Data User.');
            window.location.href='data_pembelian.php';
          </script>";
    exit;
} elseif ($_SESSION["role"] === "inventory") {
    echo "<script>
            alert('⚠️ Akses ditolak! Inventory tidak boleh membuka Data User.');
            window.location.href='data_barang.php';
          </script>";
    exit;
} elseif ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Admin atau Super Admin yang boleh membuka halaman ini.');
            window.location.href='data_barang.php';
          </script>";
    exit;
}


// Pencarian user
if (isset($_GET["cari"])) {
    $keyword = $_GET["keyword"];
    $user = tampil("SELECT * FROM users WHERE username LIKE '%$keyword%'");
} else {
    $user = tampil("SELECT * FROM users");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - Cihuy Market</title>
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
        <h1 class="mb-4">Data Tabel User</h1>

        <!-- Tambah user hanya Super Admin -->
        <?php if ($_SESSION["role"] === "super_admin"): ?>
            <a href="tambah_user.php" class="btn btn-primary mb-3">+ Tambah User</a>
        <?php else: ?>
            <button class="btn btn-secondary mb-3" disabled>+ Tambah User (Hanya Super Admin)</button>
        <?php endif; ?>

        <!-- Form pencarian -->
        <form action="" method="get" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="keyword" class="form-control" placeholder="Cari username..."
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
                        <th>Username</th>
                        <th>Password (MD5)</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($user)): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($user as $row): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $row['username']; ?></td>
                                <td><?= $row['password']; ?></td>
                                <td><?= $row['role']; ?></td>
                                <td>
                                    <?php if ($_SESSION["role"] === "super_admin"): ?>
                                        <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus_user.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus user ini?');">Hapus</a>
                                    <?php else: ?>
                                        <span class="text-muted">Hanya Super Admin</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Tidak ada data user.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>