<?php
session_start();
require "fungsi.php";

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "super_admin") {
    echo "<script>
            alert('⚠️ Akses ditolak! Hanya Super Admin yang boleh menghapus user.');
            window.location.href='data_user.php';
          </script>";
    exit;
}

$id = $_GET["id"];

// Cegah hapus super admin
$user = tampil("SELECT * FROM users WHERE id=$id")[0];
if ($user['role'] === 'super_admin') {
    echo "<script>
            alert('⚠️ Tidak bisa menghapus Super Admin lain!');
            window.location.href='data_user.php';
          </script>";
    exit;
}

global $conn; // ✅ pakai $conn

if (mysqli_query($conn, "DELETE FROM users WHERE id=$id")) {
    echo "<script>
            alert('✅ User berhasil dihapus!');
            window.location.href='data_user.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Gagal menghapus user!');
            window.location.href='data_user.php';
          </script>";
}
