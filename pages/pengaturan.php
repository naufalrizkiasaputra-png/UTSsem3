<?php
session_start();
include '../pages/includes/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan Admin - Play & Go</title>
<link rel="stylesheet" href="../css/style.css">
<style>
.form-container { max-width: 400px; margin-bottom: 30px; }
.form-container input, .form-container button { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc; }
.form-container button { background-color: #2ecc71; color: white; border: none; cursor: pointer; }
.form-container button:hover { background-color: #27ae60; }
.data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.data-table th, .data-table td { border: 1px solid #444; padding: 10px; text-align: left; }
.btn-edit { background: #3498db; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; }
.btn-hapus { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; }
.btn-logout { background: #e67e22; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; float:right; margin-right:20px;}
.btn-logout:hover { background: #d35400; }
</style>
</head>
<body>
<div class="sidebar">
<h2>Play & Go Admin</h2>
<ul>
  <li><a href="../admin/dashboard.php">Dashboard</a></li>
  <li><a href="data-room.php">Data Room</a></li>
  <li><a href="pelanggan.php">Pelanggan</a></li>
  <li><a href="admin_transaksi.php">Transaksi</a></li>
  <li><a href="laporan.php">Laporan</a></li>
  <li><a class="active" href="pengaturan.php">Pengaturan</a></li>
</ul>
</div>

<div class="main-content">
<h1>Pengaturan Admin
  <a href="logout.php" class="btn-logout">Logout</a>
</h1>

<div class="form-container">
<h3>Tambah Admin Baru</h3>
<form action="../proses/tambah_admin.php" method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<input type="text" name="nama_admin" placeholder="Nama Lengkap" required>
<button type="submit" name="submit">Tambah</button>
</form>
</div>

<table class="data-table">
<tr>
<th>ID</th>
<th>Username</th>
<th>Nama Admin</th>
<th>Aksi</th>
</tr>
<?php
$result = mysqli_query($koneksi, "SELECT * FROM admin");
while($a = mysqli_fetch_assoc($result)) {
    echo '<tr>
            <td>'.$a['id_admin'].'</td>
            <td>'.$a['username'].'</td>
            <td>'.$a['nama_admin'].'</td>
            <td>
              <a href="../proses/edit_admin.php?id='.$a['id_admin'].'" class="btn-edit">Edit</a>
              <a href="../proses/hapus_admin.php?id='.$a['id_admin'].'" class="btn-hapus"
                 onclick="return confirm(\'Hapus admin ini?\');">Hapus</a>
            </td>
          </tr>';
}
?>
</table>
</div>
</body>
</html>
