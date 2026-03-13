<?php
session_start();
include 'includes/koneksi.php'; // sesuaikan path

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['user_id'];

// Ambil daftar room
$rooms = $koneksi->query("SELECT * FROM room");

// Ambil tanggal dari form atau default ke hari ini
$tanggal_sewa = isset($_POST['tanggal']) ? $_POST['tanggal'] : date("Y-m-d");

// Generate daftar jam mulai (08:00 s/d 22:00)
$jam_mulai_options = [];
for ($jam = 8; $jam <= 22; $jam++) {
    $jam_mulai_options[] = str_pad($jam, 2, "0", STR_PAD_LEFT) . ":00";
}

// Hapus jam yang sudah dipesan
$id_room = isset($_POST['id_room']) ? $_POST['id_room'] : null;
if ($id_room) {
    $result_terpakai = $koneksi->query("SELECT jam_mulai, lama_sewa FROM transaksi WHERE id_room='$id_room' AND tanggal='$tanggal_sewa'");
    if ($result_terpakai) {
        while ($row = $result_terpakai->fetch_assoc()) {
            $jam_awal = (int)explode(":", $row['jam_mulai'])[0];
            for ($i=0; $i < $row['lama_sewa']; $i++) {
                $jam_hilang = str_pad($jam_awal + $i, 2, "0", STR_PAD_LEFT) . ":00";
                if (($key = array_search($jam_hilang, $jam_mulai_options)) !== false) {
                    unset($jam_mulai_options[$key]);
                }
            }
        }
    }
}

// Proses sewa
if (isset($_POST['sewa'])) {
    $id_room = $_POST['id_room'];
    $jam_mulai = $_POST['jam_mulai'];
    $lama_sewa = $_POST['lama_sewa'];

    // Cek ketersediaan jam
    $jam_available = true;
    for ($i=0; $i < $lama_sewa; $i++) {
        $jam_check = str_pad((int)explode(":", $jam_mulai)[0] + $i, 2, "0", STR_PAD_LEFT) . ":00";
        if (!in_array($jam_check, $jam_mulai_options)) {
            $jam_available = false;
            break;
        }
    }

    if ($jam_available) {
        $room_data = $koneksi->query("SELECT harga_perjam FROM room WHERE id_room='$id_room'")->fetch_assoc();
        $total_harga = $room_data['harga_perjam'] * $lama_sewa;

        $jam_selesai_dt = DateTime::createFromFormat('H:i', $jam_mulai);
        $jam_selesai_dt->modify("+$lama_sewa hours");
        $jam_selesai = $jam_selesai_dt->format('H:i');

        // Tambahkan field status agar tidak error
        $insert = $koneksi->query("INSERT INTO transaksi 
            (id_pelanggan, id_room, jam_mulai, jam_selesai, lama_sewa, total_harga, tanggal, status)
            VALUES
            ('$id_pelanggan', '$id_room', '$jam_mulai', '$jam_selesai', '$lama_sewa', '$total_harga', '$tanggal_sewa', 'Belum Bayar')");

        if ($insert) {
            // Redirect ke halaman transaksi setelah berhasil sewa
            header("Location: transaksi.php");
            exit;
        } else {
            $error = "Terjadi kesalahan: " . $koneksi->error;
        }
    } else {
        $error = "Jam yang dipilih sudah tidak tersedia!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sewa PS | Play & Go</title>
    <link rel="stylesheet" href="../cssaja/sewa.css">
</head>
<body>
<div class="container">
    <h2>Price List & Sewa PS</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Room</th>
            <th>Harga / Jam</th>
            <th>Kapasitas</th>
        </tr>
        <?php while($row = $rooms->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nama_room'] ?></td>
            <td>Rp. <?= number_format($row['harga_perjam'], 0, ',', '.') ?></td>
            <td><?= $row['kapasitas'] ?> org</td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>Form Pemesanan</h3>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $tanggal_sewa ?>" required><br><br>

        <label>Room:</label>
        <select name="id_room" required onchange="this.form.submit()">
            <option value="">-- Pilih Room --</option>
            <?php
            $rooms->data_seek(0);
            while($r = $rooms->fetch_assoc()):
            ?>
                <option value="<?= $r['id_room'] ?>" <?= (isset($id_room) && $id_room==$r['id_room'])?'selected':'' ?>>
                    <?= $r['nama_room'] ?> (Rp. <?= number_format($r['harga_perjam'], 0, ',', '.') ?>/jam)
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Jam Mulai:</label>
        <select name="jam_mulai" required>
            <?php foreach ($jam_mulai_options as $jam_opt): ?>
                <option value="<?= $jam_opt ?>"><?= $jam_opt ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Lama Sewa (jam):</label>
        <select name="lama_sewa" required>
            <?php for ($i=1; $i<=8; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?> jam</option>
            <?php endfor; ?>
        </select><br><br>

        <button type="submit" name="sewa">Sewa Sekarang</button>
    </form>

    <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>

