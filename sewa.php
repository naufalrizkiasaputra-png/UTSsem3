<?php
include '../config/koneksi.php';
$id_room = $_GET['id_room'];
$data = mysqli_query($koneksi, "SELECT * FROM room WHERE id_room='$id_room'");
$room = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sewa <?= $room['nama_room'] ?> | PlayAndGo</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      background: #111;
      color: white;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-sewa {
      background: #1e1e1e;
      padding: 30px;
      border-radius: 15px;
      border: 1px solid #c20000;
      width: 400px;
      box-shadow: 0 0 15px rgba(255,0,0,0.3);
    }
    .form-sewa h2 {
      text-align: center;
      color: #ff3b3b;
    }
    .form-sewa input, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: #333;
      color: white;
    }
    .form-sewa button {
      width: 100%;
      padding: 12px;
      background: #c20000;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }
    .form-sewa button:hover {
      background: #ff3b3b;
    }
  </style>
</head>
<body>
  <form class="form-sewa" action="../proses/tambah_pelanggan.php" method="POST">
    <h2>Sewa <?= $room['nama_room'] ?></h2>

    <input type="hidden" name="room_id" value="<?= $room['id_room'] ?>">
    <input type="text" name="nama_pelanggan" placeholder="Nama Anda" required>
    <input type="time" name="jam_mulai" required>
    <input type="number" name="lama_sewa" placeholder="Lama Sewa (jam)" required>

    <button type="submit">Konfirmasi Sewa</button>
  </form>
</body>
</html>