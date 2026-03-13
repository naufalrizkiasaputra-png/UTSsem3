<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$koneksi->query("
    UPDATE transaksi 
    SET status='Selesai'
    WHERE id_transaksi='$id'
");

echo "OK";
?>