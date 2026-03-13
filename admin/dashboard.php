<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - PlayAndGo</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="sidebar">
    <h2>PlayAndGo Admin</h2>
    <ul>
      <li><a href="../admin/dashboard.php">Dashboard</a></li>
      <li><a href="../pages/data-room.php">Data Room</a></li>
      <li><a href="../pages/pelanggan.php">Pelanggan</a></li>
      <li><a href="../pages/admin_transaksi.php">Transaksi</a></li>
      <li><a href="../pages/laporan.php">Laporan</a></li>
      <li><a href="../pages/pengaturan.php">Pengaturan</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h1>Dashboard</h1>
    <div class="cards">
      <?php
        $q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS total_room FROM room");
        $q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pelanggan FROM pelanggan");
        $q3 = mysqli_query($koneksi, "SELECT COUNT(*) AS total_transaksi FROM transaksi");
        $r1 = mysqli_fetch_assoc($q1);
        $r2 = mysqli_fetch_assoc($q2);
        $r3 = mysqli_fetch_assoc($q3);
      ?>
      <div class="card"><h3>Total Room</h3><p><?= $r1['total_room'] ?></p></div>
      <div class="card"><h3>Total Pelanggan</h3><p><?= $r2['total_pelanggan'] ?></p></div>
      <div class="card"><h3>Total Transaksi</h3><p><?= $r3['total_transaksi'] ?></p></div>
    </div>
  </div>
</body>
</html>