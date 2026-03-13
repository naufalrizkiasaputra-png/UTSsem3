<?php
include '../config/koneksi.php';

$nama = $_POST['nama_pelanggan'];
$room = $_POST['room_id'];
$jam_mulai = $_POST['jam_mulai'];
$lama = $_POST['lama_sewa'];

mysqli_query($koneksi, "
  INSERT INTO pelanggan (nama_pelanggan, room_id, jam_mulai, lama_sewa)
  VALUES ('$nama', '$room', '$jam_mulai', '$lama')
");

header("Location: ../pages/pelanggan.php");
?>