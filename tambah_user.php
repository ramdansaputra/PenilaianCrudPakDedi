<?php
require "fungsi.php";
session_start();

// Hanya super_admin yang boleh tambah user
if (!isset($_SESSION["login"]) || $_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Super Admin yang bisa menambah user.');
            window.location.href='data_user.php';
          </script>";
    exit;
}

if (isset($_POST["tambah"])) {
    $username = htmlspecialchars($_POST["username"]);
    $password = md5($_POST["password"]); // sebaiknya pakai password_hash di real project
    $role     = $_POST["role"];

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('✅ User baru berhasil ditambahkan!');
                document.location.href = 'data_user.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal menambahkan user!');
                document.location.href = 'data_user.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Cihuy Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="width: 400px;">
            <h3 class="text-center mb-4">Tambah User Baru</h3>
            <form action="" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="super_admin">Super Admin</option>
                        <option value="admin">Admin</option>
                        <option value="inventory">Inventory</option>
                        <option value="kasir">Kasir</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="data_user.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>