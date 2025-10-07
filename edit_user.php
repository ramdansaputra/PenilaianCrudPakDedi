<?php
session_start();
require "fungsi.php";

// Cek login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Hanya Super Admin yang boleh edit
if ($_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Super Admin yang boleh mengedit user.');
            window.location.href='data_user.php';
          </script>";
    exit;
}

// Ambil data user berdasarkan ID
$id = $_GET["id"];
$user = tampil("SELECT * FROM users WHERE id = $id")[0];

// Proses update
if (isset($_POST["submit"])) {
    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);
    $role = htmlspecialchars($_POST["role"]);

    // Jika password tidak diganti, tetap gunakan yang lama
    if ($password === "") {
        $query = "UPDATE users SET username='$username', role='$role' WHERE id=$id";
    } else {
        $password = md5($password);
        $query = "UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('✅ Data user berhasil diupdate!');
                window.location.href='data_user.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal mengupdate user!');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Cihuy Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h2>Edit User</h2>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= $user['username']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="super_admin" <?= $user['role'] === 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="kasir" <?= $user['role'] === 'kasir' ? 'selected' : ''; ?>>Kasir</option>
                    <option value="inventory" <?= $user['role'] === 'inventory' ? 'selected' : ''; ?>>Inventory</option>
                </select>
            </div>
            <button type="submit" name="submit" class="btn btn-success">Simpan</button>
            <a href="data_user.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>