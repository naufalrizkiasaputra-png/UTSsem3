<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
header("Location: ../pages/pelanggan.php");
?>