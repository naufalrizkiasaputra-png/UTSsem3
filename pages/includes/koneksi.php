<?php
$koneksi = new mysqli("localhost", "root", "root", "playandgo_db");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>