<?php 
include '../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan - PlayAndGo</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #444;
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>PlayAndGo Admin</h2>
    <ul>
        <li><a href="../admin/dashboard.php">Dashboard</a></li>
        <li><a href="data-room.php">Data Room</a></li>
        <li><a class="active" href="pelanggan.php">Pelanggan</a></li>
        <li><a href="admin_transaksi.php">Transaksi</a></li>
        <li><a href="laporan.php">Laporan</a></li>
        <li><a href="pengaturan.php">Pengaturan</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Data Pelanggan</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Room</th>
        </tr>

        <?php
        // Cek apakah kolom room_id ada di tabel pelanggan
        $cek = mysqli_query($koneksi, "SHOW COLUMNS FROM pelanggan LIKE 'room_id'");
        $ada_room = mysqli_num_rows($cek) > 0;

        if($ada_room){
            // Jika ada kolom room_id, lakukan join dengan table room
            $query = "
                SELECT p.*, r.nama_room 
                FROM pelanggan p
                LEFT JOIN room r ON p.room_id = r.id_room
                ORDER BY p.id_pelanggan ASC
            ";
        } else {
            // Jika tidak ada kolom room_id, tampilkan data pelanggan tanpa room
            $query = "
                SELECT *, NULL as nama_room 
                FROM pelanggan
                ORDER BY id_pelanggan ASC
            ";
        }

        $data = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

        while($d = mysqli_fetch_assoc($data)){
            echo "<tr>
                    <td>{$d['id_pelanggan']}</td>
                    <td>{$d['nama_pelanggan']}</td>
                    <td>" . ($d['nama_room'] ?? '-') . "</td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
