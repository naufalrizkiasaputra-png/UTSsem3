<?php
session_start();
include '../config/koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);
    if (password_verify($password, $data['password'])) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['id_admin'] = $data['id_admin'];
        $_SESSION['status'] = "login";
        header("Location: ../index.php");
    } else {
        header("Location: ../login.php?pesan=gagal");
    }
} else {
    header("Location: ../login.php?pesan=gagal");
}
?>