<?php
include '../config/koneksi.php';

if(isset($_GET['id'])) {
  $id = $_GET['id'];
  $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM admin WHERE id_admin='$id'"));
}

if(isset($_POST['update'])) {
  $id = $_POST['id_admin'];
  $nama = $_POST['nama_admin'];
  $username = $_POST['username'];
  mysqli_query($koneksi, "UPDATE admin SET username='$username', nama_admin='$nama' WHERE id_admin='$id'");
  header("Location: ../pages/pengaturan.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Admin</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="main-content">
    <h2>Edit Data Admin</h2>
    <form method="POST">
      <input type="hidden" name="id_admin" value="<?= $data['id_admin'] ?>">
      <input type="text" name="username" value="<?= $data['username'] ?>" required>
      <input type="text" name="nama_admin" value="<?= $data['nama_admin'] ?>" required>
      <button type="submit" name="update">Simpan</button>
    </form>
  </div>
</body>
</html>