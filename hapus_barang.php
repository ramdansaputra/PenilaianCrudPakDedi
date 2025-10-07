<?php
$conn = mysqli_connect("localhost", "root", "", "barang");
$id_barang = $_GET["id_barang"];

$query = "DELETE FROM barang WHERE id_barang = '$id_barang'";
mysqli_query($conn, $query);
header("Location: data_barang.php");
exit;
?>