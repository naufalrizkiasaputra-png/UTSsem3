<?php
include '/config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PlayAndGo | Pilih Ruangan</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #111;
      color: white;
      margin: 0;
      padding: 0;
    }
    header {
      background: #c20000;
      padding: 20px;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
    }
    .room-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      padding: 30px;
    }
    .room-card {
      background: #1e1e1e;
      border: 1px solid #c20000;
      border-radius: 15px;
      text-align: center;
      padding: 20px;
      box-shadow: 0 0 10px rgba(255,0,0,0.3);
    }
    .room-card h3 {
      color: #ff4444;
      margin-bottom: 10px;
    }
    .room-card p {
      font-size: 14px;
      color: #ccc;
      margin-bottom: 15px;
    }
    .room-card a {
      text-decoration: none;
      background: #c20000;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
    }
    .room-card a:hover {
      background: #ff3b3b;
    }
  </style>
</head>
<body>
  <header>🎮 PlayAndGo Rental PS - Pilih Ruangan</header>

  <div class="room-container">
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM room");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "
        <div class='room-card'>
          <h3>{$row['nama_room']}</h3>
          <p>Harga: Rp ".number_format($row['harga_perjam'],0,',','.')." / jam</p>
          <p>Kapasitas: {$row['kapasitas']} orang</p>
          <a href='sewa.php?id_room={$row['id_room']}'>Sewa Sekarang</a>
        </div>
      ";
    }
    ?>
  </div>
</body>
</html>