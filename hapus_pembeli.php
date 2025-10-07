<?php
$conn = mysqli_connect("localhost", "root", "", "barang");
$id_pembeli = $_GET["id_pembeli"];

$query = "DELETE FROM pembeli WHERE id_pembeli = '$id_pembeli'";
mysqli_query($conn, $query);
header("Location: data_pembeli.php");
exit;
