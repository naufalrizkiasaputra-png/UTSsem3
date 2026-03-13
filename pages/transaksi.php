<?php
session_start();
include '../pages/includes/koneksi.php'; // sesuaikan path

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['user_id'];

// Ambil transaksi terakhir user
function getTransaksi($koneksi, $id_pelanggan) {
    $query = "SELECT t.*, r.nama_room, r.harga_perjam 
              FROM transaksi t 
              JOIN room r ON t.id_room = r.id_room 
              WHERE t.id_pelanggan=? 
              ORDER BY t.id_transaksi DESC LIMIT 1";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_pelanggan);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

$transaksi = getTransaksi($koneksi, $id_pelanggan);
$success = "";

if (!$transaksi) {
    $no_transaksi = true;
} else {
    $no_transaksi = false;
    $status = $transaksi['status'];

    // Hitung jam selesai
    $lama = (int)$transaksi['lama_sewa'];
    $jam_mulai_raw = trim($transaksi['jam_mulai']);
    $jam_selesai = "-";

    if ($jam_mulai_raw !== "" && $lama > 0) {
        $jam_mulai_dt = DateTime::createFromFormat("H:i", $jam_mulai_raw)
                        ?: DateTime::createFromFormat("H.i", $jam_mulai_raw)
                        ?: DateTime::createFromFormat("H", $jam_mulai_raw)
                        ?: DateTime::createFromFormat("H:i:s", $jam_mulai_raw);
        if ($jam_mulai_dt) {
            $jam_mulai_dt->modify("+{$lama} hours");
            $jam_selesai = $jam_mulai_dt->format("H:i");
        }
    }

    // Proses pembayaran
    if (isset($_POST['bayar']) && $status != "Berhasil") {
        $metode = $_POST['metode'] ?? "";

        if ($metode === "") {
            $success = "Silakan pilih metode pembayaran!";
        } else {
            if (!is_dir("../uploads")) mkdir("../uploads", 0777, true);

            $bukti = NULL;
            if (!empty($_FILES['bukti']['name'])) {
                $namaBaru = time() . "_" . basename($_FILES['bukti']['name']);
                $temp = $_FILES['bukti']['tmp_name'];
                $target = "../uploads/" . $namaBaru;
                if (move_uploaded_file($temp, $target)) $bukti = $namaBaru;
            }

            $stmt = $koneksi->prepare("
                UPDATE transaksi
                SET metode_pembayaran=?, bukti_pembayaran=?, status='Pending'
                WHERE id_transaksi=?
            ");
            $stmt->bind_param("ssi", $metode, $bukti, $transaksi['id_transaksi']);
            $stmt->execute();

            $success = "Pembayaran berhasil dikirim.";
            $transaksi = getTransaksi($koneksi, $id_pelanggan);
            $status = $transaksi['status'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi | Play & Go</title>
    <link rel="stylesheet" href="../cssaja/transaksi.css">
    <?php if (!$no_transaksi && $status == "Pending"): ?>
    <script>
        setTimeout(() => { location.reload(); }, 3000);
    </script>
    <?php endif; ?>
    <script>
        function tampilkan() {
            let metode = document.querySelector('input[name="metode"]:checked');
            if (!metode) return;
            document.getElementById("qris").style.display = (metode.value === "QRIS") ? "block" : "none";
            document.getElementById("transfer").style.display = (metode.value === "Transfer Bank") ? "block" : "none";
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Detail Transaksi</h2>

    <?php if ($no_transaksi): ?>
        <p>Belum ada transaksi.</p>
        <a href="sewa.php">Sewa Sekarang</a>
    <?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Room</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Lama Sewa</th>
            <th>Harga / Jam</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
        </tr>
        <tr>
            <td><?= $transaksi['nama_room'] ?></td>
            <td><?= date("H:i", strtotime($transaksi['jam_mulai'])) ?></td>
            <td><?= $jam_selesai ?></td>
            <td><?= $transaksi['lama_sewa'] ?> jam</td>
            <td>Rp <?= number_format($transaksi['harga_perjam'],0,',','.') ?></td>
            <td>Rp <?= number_format($transaksi['total_harga'],0,',','.') ?></td>
            <td><?= $transaksi['tanggal'] ?></td>
        </tr>
    </table>

    <h3>Status Pembayaran: <b><?= $status ?></b></h3>

    <?php if ($status !== "Berhasil"): ?>
        <form method="POST" enctype="multipart/form-data">
            <label><input type="radio" name="metode" value="QRIS" onclick="tampilkan()"> QRIS</label><br>
            <label><input type="radio" name="metode" value="Transfer Bank" onclick="tampilkan()"> Transfer Bank</label><br><br>

            <div id="qris" style="display:none; margin-bottom:15px;">
                <h4>Scan QRIS:</h4>
                <img src="../projectroot/assets/qris.jpg" width="250">
            </div>

            <div id="transfer" style="display:none; margin-bottom:15px;">
                <h4>Transfer ke:</h4>
                <p><b>BCA</b></p>
                <p><b>1234567890</b></p>
            </div>

            Upload Bukti Pembayaran:<br>
            <input type="file" name="bukti" accept="image/*"><br><br>

            <button type="submit" name="bayar">Bayar Sekarang</button>
        </form>
    <?php else: ?>
        <p style="color:green; font-weight:bold;">Pembayaran telah dikonfirmasi admin.</p>
    <?php endif; ?>

    <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
    <br><a href="dashboard.php">Kembali ke Dashboard</a>
    <?php endif; ?>
</div>
</body>
</html>
