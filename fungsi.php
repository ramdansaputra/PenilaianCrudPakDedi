<?php
$conn = mysqli_connect("localhost", "root", "", "barang");

function tampil($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function tambah_barang($data) {
    global $conn;

    $nama_barang = htmlspecialchars($data["nama_barang"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);

    $query = "INSERT INTO barang (nama_barang, harga, stok) 
              VALUES ('$nama_barang','$harga','$stok')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function tambah_pembeli($data) {
    global $conn;

    $nama_pembeli = htmlspecialchars($data["nama_pembeli"]);
    $no_hp = htmlspecialchars($data["no_hp"]);
    $alamat = htmlspecialchars($data["alamat"]);

    $query = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat) 
              VALUES ('$nama_pembeli', '$no_hp', '$alamat')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function tambah_pembelian($data) {
    global $conn;

    $id_pembeli = htmlspecialchars($data["id_pembeli"]);
    $id_barang  = htmlspecialchars($data["id_barang"]);
    $jml_beli   = htmlspecialchars($data["jml_beli"]);

    $barang = mysqli_query($conn, "SELECT harga FROM barang WHERE id_barang = '$id_barang'");
    $row = mysqli_fetch_assoc($barang);
    $harga = $row["harga"];

    $total = $harga * $jml_beli;

    $query = "INSERT INTO pembelian (id_pembeli, id_barang, jml_beli, total, tgl_pembelian)
              VALUES ('$id_pembeli', '$id_barang', '$jml_beli', '$total', NOW())";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function edit_barang($data) {
    global $conn;

    $id_barang = $data["id_barang"];
    $nama_barang = htmlspecialchars($data["nama_barang"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);

    $query = "UPDATE barang 
              SET nama_barang='$nama_barang', harga='$harga', stok='$stok' 
              WHERE id_barang = '$id_barang'";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function edit_pembeli($data) {
    global $conn;
    $id_pembeli = $data["id_pembeli"];
    $nama_pembeli = htmlspecialchars($data["nama_pembeli"]);
    $no_hp = htmlspecialchars($data["no_hp"]);
    $alamat = htmlspecialchars($data["alamat"]);

    $query = "UPDATE pembeli 
              SET nama_pembeli='$nama_pembeli', no_hp='$no_hp', alamat='$alamat' 
              WHERE id_pembeli = '$id_pembeli'";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function edit_pembelian($data) {
    global $conn;

    $id_pembelian = $data["id_pembelian"];
    $id_pembeli = htmlspecialchars($data["id_pembeli"]);
    $id_barang = htmlspecialchars($data["id_barang"]);
    $total = htmlspecialchars($data["total"]);
    $tgl_pembelian = htmlspecialchars($data["tgl_pembelian"]);

    $query = "UPDATE pembelian SET 
                id_pembeli = '$id_pembeli',
                id_barang = '$id_barang',
                total = '$total',
                tgl_pembelian = '$tgl_pembelian'
              WHERE id_pembelian = $id_pembelian";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
