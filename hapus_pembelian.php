<?php
$conn = mysqli_connect("localhost", "root", "", "barang");
$id_pembelian = $_GET["id_pembelian"];

$query = "DELETE FROM pembelian WHERE id_pembelian = '$id_pembelian'";
mysqli_query($conn, $query);
header("Location: data_pembelian.php");
exit;
