<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan - PlayAndGo</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="sidebar">
    <h2>PlayAndGo Admin</h2>
    <ul>
      <li><a href="../admin/dashboard.php">Dashboard</a></li>
      <li><a href="data-room.php">Data Room</a></li>
      <li><a href="pelanggan.php">Pelanggan</a></li>
      <li><a href="admin_transaksi.php">Transaksi</a></li>
      <li><a class="active" href="laporan.php">Laporan</a></li>
      <li><a href="pengaturan.php">Pengaturan</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h1>Laporan Penyewaan</h1>

    <table class="data-table">
      <tr>
        <th>Tanggal</th>
        <th>Nama Pelanggan</th>
        <th>Ruangan</th>
        <th>Jam</th>
        <th>Total Harga</th>
      </tr>

      <?php
        $total = 0;
        $query = "
          SELECT t.*, p.nama_pelanggan, r.nama_room 
          FROM transaksi t
          JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
          JOIN room r ON t.id_room = r.id_room
          ORDER BY t.tanggal DESC
        ";
        $data = mysqli_query($koneksi, $query);
        while($row = mysqli_fetch_assoc($data)) {
          $total += $row['total_harga'];
          echo "
          <tr>
            <td>{$row['tanggal']}</td>
            <td>{$row['nama_pelanggan']}</td>
            <td>{$row['nama_room']}</td>
            <td>{$row['total_jam']}</td>
            <td>Rp " . number_format($row['total_harga'],0,',','.') . "</td>
          </tr>";
        }
      ?>
      <tr>
        <th colspan="4" style="text-align:right;">Total Pendapatan:</th>
        <th>Rp <?= number_format($total,0,',','.') ?></th>
      </tr>
    </table>
  </div>
</body>
</html>