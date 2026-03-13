<?php
include '../pages/includes/koneksi.php';

if (isset($_POST['register'])) {
    // Ambil data dari form
    $nama_pelanggan = $_POST['nama'];   // Nama lengkap
    $username = $_POST['username'];     // Username
    $password = $_POST['password'];     // Password (tanpa hash)

    // Validasi: cek apakah username sudah ada
    $cek = $koneksi->query("SELECT * FROM pelanggan WHERE username='$username'");
    if ($cek->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {

        // Simpan langsung tanpa hash
        $query = "INSERT INTO pelanggan (nama_pelanggan, username, password) 
                  VALUES ('$nama_pelanggan', '$username', '$password')";
        $insert = $koneksi->query($query);

        if ($insert) {
            $success = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Terjadi kesalahan saat menyimpan data: " . $koneksi->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Play & Go</title>
    <link rel="stylesheet" href="../cssaja/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Daftar Akun Baru</h2>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="register">Daftar</button>
        </form>

        <?php 
        if (isset($error)) echo "<p class='error'>$error</p>";
        if (isset($success)) echo "<p class='success'>$success</p>";
        ?>

        <p class="toggle">Sudah punya akun? 
            <a href="login.php">Login di sini</a>
        </p>
    </div>
</body>
</html>
