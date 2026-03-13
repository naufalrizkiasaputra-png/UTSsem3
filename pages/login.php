<?php
session_start();
include '../pages/includes/koneksi.php';

$error = '';

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // ======= Cek admin =======
    $adminQuery = $koneksi->query("SELECT * FROM admin WHERE username='$username'");
    if($adminQuery->num_rows > 0){
        $admin = $adminQuery->fetch_assoc();

        // Password tanpa hash
        if($password === $admin['password']){
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_nama'] = $admin['nama_admin'];
            $_SESSION['role'] = 'admin';
            header("Location: ../admin/dashboard.php");
            exit;
        }
    }

    // ======= Cek pelanggan =======
    $userQuery = $koneksi->query("SELECT * FROM pelanggan WHERE username='$username'");
    if($userQuery->num_rows > 0){
        $user = $userQuery->fetch_assoc();

        // Password tanpa hash
        if($password === $user['password']){
            $_SESSION['user_id'] = $user['id_pelanggan'];
            $_SESSION['user_nama'] = $user['nama_pelanggan'];
            $_SESSION['role'] = 'user';
            header("Location: ../pages/dashboard.php");
            exit;
        }
    }

    // Jika tidak cocok admin atau pelanggan
    $error = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Play & Go</title>
<link rel="stylesheet" href="../cssaja/login.css">
</head>
<body>
<div class="login-container">
<h2>Login Play & Go</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

<p class="toggle">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>
</body>
</html>
