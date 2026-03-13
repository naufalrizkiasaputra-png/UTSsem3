<?php
include '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $nama_room = $_POST['nama_room'];
    $harga_perjam = $_POST['harga_perjam'];
    $kapasitas = $_POST['kapasitas'];

    $query = "INSERT INTO room (nama_room, harga_perjam, kapasitas) 
              VALUES ('$nama_room', '$harga_perjam', '$kapasitas')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../pages/data-room.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>