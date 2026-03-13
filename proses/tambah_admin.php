<?php
include '../config/koneksi.php';

if(isset($_POST['submit'])){

    // Ambil data dari form dan escape
    $username   = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password   = mysqli_real_escape_string($koneksi, $_POST['password']);
    $nama_admin = mysqli_real_escape_string($koneksi, $_POST['nama_admin']);

    // Simpan password tanpa hash
    $query = "INSERT INTO admin (username, password, nama_admin) 
              VALUES ('$username', '$password', '$nama_admin')";

    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Admin baru berhasil ditambahkan');window.location='../pages/pengaturan.php';</script>";
    } else {
        die("Query error: " . mysqli_error($koneksi));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin - PlayAndGo</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 400px; margin: auto; }
        input[type=text], input[type=password], button {
            width: 100%; padding: 10px; margin-bottom: 10px;
            border-radius: 4px; border: 1px solid #ccc;
        }
        button {
            background-color: #2ecc71; color: white; border: none; cursor: pointer;
        }
        button:hover { background-color: #27ae60; }
    </style>
</head>
<body>

<h2>Tambah Admin Baru</h2>

<form method="POST" action="">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="nama_admin" placeholder="Nama Lengkap" required>
    <button type="submit" name="submit">Tambah Admin</button>
</form>

</body>
</html>
