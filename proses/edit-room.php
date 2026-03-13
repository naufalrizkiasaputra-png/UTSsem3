<?php
include '../config/koneksi.php';

if(isset($_GET['id'])) {
  $id = $_GET['id'];
  $result = mysqli_query($koneksi, "SELECT * FROM room WHERE id_room='$id'");
  $data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Room</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="main-content">
    <h2>Edit Room</h2>
    <form action="" method="POST">
      <input type="hidden" name="id_room" value="<?= $data['id_room'] ?>">
      <input type="text" name="nama_room" value="<?= $data['nama_room'] ?>" required>
      <input type="number" name="harga_perjam" value="<?= $data['harga_perjam'] ?>" required>
      <button type="submit" name="update">Simpan</button>
    </form>
  </div>
</body>
</html>

<?php
if(isset($_POST['update'])) {
  $id = $_POST['id_room'];
  $nama = $_POST['nama_room'];
  $harga = $_POST['harga_perjam'];

  mysqli_query($koneksi, "UPDATE room SET nama_room='$nama', harga_perjam='$harga' WHERE id_room='$id'");
  header("Location: ../pages/data-room.php");
}
?>