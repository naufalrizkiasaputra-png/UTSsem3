<?php
session_start();

// Jika ingin cek login di sini, bisa pakai:
// if(!isset($_SESSION['user_id'])){
//     echo "<script>alert('Silakan login terlebih dahulu');</script>";
// }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Play&Go - Dashboard</title>
  <link rel="stylesheet" href="../cssaja/dashboarduser.css">

</head>
<body class="home-body">

<header class="home-header">
  <h1 class="logo">🎮 Play<span>&</span>Go</h1>
  <nav>
    <ul class="nav-links">
      <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="../pages/logout.php" class="btn-contact">Logout</a></li>
      <?php else: ?>
        <li><a href="../pages/login.php" class="btn-login">Login</a></li>
        <li><a href="../pages/register.php" class="btn-contact">Daftar</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<section class="hero">
  <div class="hero-content">
    <h2>Selamat Datang di Play&Go!</h2>
    <p>Tempat rental PlayStation terbaik dengan berbagai jenis ruangan dan harga terjangkau.</p>
    <a href="../pages/sewa.php" class="btn-primary">Sewa Sekarang</a>
  </div>
</section>

<section id="contact" class="contact-section">
  <h3>Hubungi Kami</h3>
  <p>📍 Alamat: Jl. Merdeka No. 123, Bandung</p>
  <p>📞 Telepon: 0812-3456-7890</p>
  <p>✉️ Email: playandgo@gmail.com</p>
</section>

<footer>
  <p>&copy; 2025 Play&Go. All Rights Reserved.</p>
</footer>

</body>
</html>
