<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Room - PlayAndGo</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="sidebar">
    <h2>PlayAndGo Admin</h2>
    <ul>
      <li><a href="../admin/dashboard.php">Dashboard</a></li>
      <li><a class="active" href="data-room.php">Data Room</a></li>
      <li><a href="pelanggan.php">Pelanggan</a></li>
      <li><a href="admin_transaksi.php">Transaksi</a></li>
      <li><a href="laporan.php">Laporan</a></li>
      <li><a href="pengaturan.php">Pengaturan</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h1>Data Room</h1>

    <!-- Form Tambah Room -->
    <div class="form-container">
      <h3>Tambah Room Baru</h3>
      <form action="../proses/tambah_room.php" method="POST">
        <input type="text" name="nama_room" placeholder="Nama Room" required>
        <input type="number" name="harga_perjam" placeholder="Harga per Jam (Rp)" required>
        <input type="number" name="kapasitas" placeholder="Kapasitas (orang)" required>
        <button type="submit" name="tambah">Tambah</button>
      </form>
    </div>

    <!-- Daftar Room -->
    <table class="data-table">
      <tr>
        <th>ID</th>
        <th>Nama Room</th>
        <th>Harga per Jam</th>
        <th>Kapasitas</th>
        <th>Aksi</th>
      </tr>
      <?php
        $result = mysqli_query($koneksi, "SELECT * FROM room");
        while($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$row['id_room']}</td>
                  <td>{$row['nama_room']}</td>
                  <td>Rp " . number_format($row['harga_perjam'], 0, ',', '.') . "</td>
                  <td>{$row['kapasitas']} org</td>
                  <td>
                    <a href='../proses/hapus_room.php?id={$row['id_room']}' class='btn-hapus'>Hapus</a>
                    <a href='../proses/edit_room.php?id={$row['id_room']}' class='btn-edit'>Edit</a>
                  </td>
                </tr>";
        }
      ?>
    </table>
  </div>
</body>
</html>