<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM room WHERE id_room='$id'");
header("Location: ../pages/data-room.php");
?>