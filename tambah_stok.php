<?php
require "fungsi.php";
session_start();

// Cek login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Cek role, hanya inventory, admin, super_admin yang boleh akses
if ($_SESSION["role"] !== "inventory" && $_SESSION["role"] !== "super_admin" && $_SESSION["role"] !== "admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Inventory, Admin, atau Super Admin yang boleh membuka halaman ini.');
            history.back();
          </script>";
    exit;
}

// Pastikan ada id_barang
if (!isset($_GET['id_barang'])) {
    header("Location: data_barang.php");
    exit;
}

$id = $_GET['id_barang'];
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id")[0];

// Proses tambah stok
if (isset($_POST['tambah'])) {
    $stok_tambah = intval($_POST['stok_tambah']);

    if ($stok_tambah > 0) {
        $stok_baru = $barang['stok'] + $stok_tambah;
        $query = "UPDATE barang SET stok = $stok_baru WHERE id_barang = $id";
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('✅ Stok berhasil ditambahkan!');
                    document.location.href = 'data_barang.php?id_barang=$id';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('❌ Gagal menambahkan stok!');
                  </script>";
        }
    } else {
        echo "<script>
                alert('⚠️ Jumlah stok yang ditambahkan harus lebih dari 0!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stok - <?= $barang['nama_barang']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h1 class="mb-4">Tambah Stok Barang</h1>
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title"><?= $barang['nama_barang']; ?></h5>
                <p><strong>Stok Saat Ini:</strong> <?= $barang['stok']; ?></p>

                <form action="" method="post">
                    <div class="mb-3">
                        <label for="stok_tambah" class="form-label">Jumlah Tambahan Stok</label>
                        <input type="number" name="stok_tambah" id="stok_tambah" class="form-control" min="1" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                    <a href="data_barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>