<?php
include '../config/koneksi.php';

$id_pelanggan = $_POST['id_pelanggan'];

$q = mysqli_query($koneksi, "
  SELECT p.*, r.harga_perjam, r.id_room 
  FROM pelanggan p
  JOIN room r ON p.room_id = r.id_room
  WHERE p.id_pelanggan = '$id_pelanggan'
");
$d = mysqli_fetch_assoc($q);

$total_jam = $d['lama_sewa'];
$total_harga = $total_jam * $d['harga_perjam'];
$tanggal = date('Y-m-d');

mysqli_query($koneksi, "
  INSERT INTO transaksi (id_pelanggan, id_room, total_jam, total_harga, tanggal)
  VALUES ('$id_pelanggan', '{$d['id_room']}', '$total_jam', '$total_harga', '$tanggal')
");

header("Location: ../pages/transaksi.php");
?>