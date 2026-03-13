<?php  
include '../config/koneksi.php';  
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - Admin PlayAndGo</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        table th, table td {
            border: 1px solid #444;
            padding: 10px;
            text-align: left;
        }

        .btn {
            padding: 7px 14px;
            border: none;
            cursor: pointer;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-cek { background: #3498db; }
        .btn-setuju { background: #2ecc71; }
        .btn-tolak { background: #e74c3c; }

        .status-pending { color: orange; font-weight: bold; }
        .status-berhasil { color: green; font-weight: bold; }
        .status-gagal { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>PlayAndGo Admin</h2>
    <ul>
      <li><a href="../admin/dashboard.php">Dashboard</a></li>
      <li><a href="../pages/data-room.php">Data Room</a></li>
      <li><a href="../pages/pelanggan.php">Pelanggan</a></li>
      <li><a href="../pages/admin_transaksi.php" class="active">Transaksi</a></li>
      <li><a href="../pages/laporan.php">Laporan</a></li>
      <li><a href="../pages/pengaturan.php">Pengaturan</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Data Transaksi</h1>

    <?php
    /* ================================
       PROSES AKSI ADMIN (SETUJU/TOLAK)
    =================================*/
    if(isset($_GET['aksi']) && isset($_GET['id'])) {

        $id = (int)$_GET['id']; // pastikan id integer

        if($_GET['aksi'] == "setuju"){
            $query = "UPDATE transaksi 
                      SET status_pembayaran='berhasil', status='berhasil' 
                      WHERE id_transaksi='$id'";
            $result = mysqli_query($koneksi, $query);
            if(!$result){
                die("Query error: " . mysqli_error($koneksi));
            }
        }

        if($_GET['aksi'] == "tolak"){
            $query = "UPDATE transaksi 
                      SET status_pembayaran='gagal', status='gagal' 
                      WHERE id_transaksi='$id'";
            $result = mysqli_query($koneksi, $query);
            if(!$result){
                die("Query error: " . mysqli_error($koneksi));
            }
        }

        echo "<script>alert('Status transaksi diperbarui');window.location='admin_transaksi.php';</script>";
        exit;
    }

    /* ================================
       LOAD SEMUA DATA TRANSAKSI
    =================================*/
    $data = mysqli_query($koneksi, "
        SELECT t.*, p.nama_pelanggan, r.nama_room 
        FROM transaksi t
        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
        JOIN room r ON t.id_room = r.id_room
        ORDER BY t.id_transaksi DESC
    ");
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Pelanggan</th>
            <th>Room</th>
            <th>Total Harga</th>
            <th>Metode</th>
            <th>Status Pembayaran</th>
            <th>Bukti</th>
            <th>Aksi Admin</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $d['id_transaksi'] ?></td>
            <td><?= $d['nama_pelanggan'] ?></td>
            <td><?= $d['nama_room'] ?></td>
            <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
            <td><?= $d['metode_pembayaran'] ?: '<i>Belum memilih</i>' ?></td>
            <td>
                <?php
                    $status = strtolower($d['status_pembayaran']);
                    if ($status == "berhasil") {
                        echo '<span class="status-berhasil">BERHASIL</span>';
                    } elseif ($status == "gagal") {
                        echo '<span class="status-gagal">DITOLAK</span>';
                    } else {
                        echo '<span class="status-pending">PENDING</span>';
                    }
                ?>
            </td>
            <td>
                <?php if($d['bukti_pembayaran']) { ?>
                    <a class="btn btn-cek"
                        href="../uploads/<?= $d['bukti_pembayaran'] ?>"
                        target="_blank">Lihat</a>
                <?php } else { ?>
                    <i>Tidak ada</i>
                <?php } ?>
            </td>
            <td>
                <?php if ($status != "berhasil") { ?>
                    <a class="btn btn-setuju"
                        href="?aksi=setuju&id=<?= $d['id_transaksi'] ?>"
                        onclick="return confirm('Setujui pembayaran ini?');">Setujui</a>
                    <a class="btn btn-tolak"
                        href="?aksi=tolak&id=<?= $d['id_transaksi'] ?>"
                        onclick="return confirm('Tolak pembayaran ini?');">Tolak</a>
                <?php } else { ?>
                    <b style="color:green;">Selesai</b>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
