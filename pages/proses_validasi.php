<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$act = $_GET['act'];

if ($act == "approve") {
    $koneksi->query("
        UPDATE transaksi SET status='Berhasil' 
        WHERE id_transaksi='$id'
    ");
} elseif ($act == "reject") {
    $koneksi->query("
        UPDATE transaksi SET status='Ditolak' 
        WHERE id_transaksi='$id'
    ");
}

header("Location: admin_transaksi.php");
exit;
?>