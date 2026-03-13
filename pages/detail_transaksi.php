<?php
session_start();
include '../pages/includes/koneksi.php';

// hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$transaksi = $koneksi->query("
    SELECT t.*, p.nama_pelanggan, r.nama_room
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN room r ON t.id_room = r.id_room
    WHERE id_transaksi='$id'
")->fetch_assoc();

if (!$transaksi) {
    echo "Transaksi tidak ditemukan."; exit;
}

// Jika admin verifikasi pembayaran
if (isset($_POST['terima'])) {
    $koneksi->query("UPDATE transaksi SET status='Berhasil' WHERE id_transaksi='$id'");
    header("Location: admin_transaksi.php");
}
if (isset($_POST['tolak'])) {
    $koneksi->query("UPDATE transaksi SET status='Ditolak' WHERE id_transaksi='$id'");
    header("Location: admin_transaksi.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi</title>
</head>
<body>

<h2>Detail Transaksi</h2>

<p><b>Nama Pelanggan:</b> <?= $transaksi['nama_pelanggan'] ?></p>
<p><b>Room:</b> <?= $transaksi['nama_room'] ?></p>
<p><b>Tanggal:</b> <?= $transaksi['tanggal'] ?></p>
<p><b>Total Harga:</b> Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
<p><b>Metode Pembayaran:</b> <?= $transaksi['metode_pembayaran'] ?></p>
<p><b>Status:</b> <?= $transaksi['status'] ?></p>

<h3>Bukti Pembayaran</h3>

<?php if ($transaksi['bukti_pembayaran']) { ?>
    <img src="../uploads/<?= $transaksi['bukti_pembayaran'] ?>" width="300">
<?php } else { ?>
    <p>User belum upload bukti.</p>
<?php } ?>

<br><br>

<form method="POST">
    <button type="submit" name="terima" style="background:green; color:white;">✔ Terima Pembayaran</button>
    <button type="submit" name="tolak" style="background:red; color:white;">✘ Tolak Pembayaran</button>
</form>

<br>
<a href="admin_transaksi.php">Kembali</a>

</body>
</html>