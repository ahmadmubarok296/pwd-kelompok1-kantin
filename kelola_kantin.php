<?php
require_once "auth.php";
require_once "koneksi.php";

$id_penjual = $_SESSION['user_id'];
$sql = "SELECT * FROM kantin WHERE id_penjual = ?";
$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_penjual);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kantin = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>kelola kantin</title>
</head>
<body>
  <?php require_once "navbar.php"; ?>
  
  <h2>Kelola Kantin</h2>
  <?php
  if(!$kantin) {
    echo "<h3>Buat Kantin</h3>";
  } else {
    echo "<h3>Edit Kantin</h3>";
  }
  ?>

  <form action="proses_kelola_kantin.php" method="post">
    <label for="nama">Nama Kantin : </label>
    <input type="text" name="nama" id="nama" value="<?php if ($kantin) { echo $kantin['nama_kantin']; } ?>" placeholder="Masukkan nama kantin"><br><br>

    <label for="status">Status Kantin : </label>
    <select name="status" id="status">
      <option value="buka" <?php if ($kantin && $kantin['status_buka'] == 'buka') { echo "selected"; } ?> >Buka</option>
      <option value="tutup" <?php if ($kantin && $kantin['status_buka'] == 'tutup') { echo "selected"; } ?> >Tutup</option>
    </select><br><br>

    <button type="submit">
      <?php
      if(!$kantin) {
        echo "Buat Kantin";
      }else {
        echo "Simpan Perubahan";
      }
      ?>
    </button>
  </form><br>
</body>
</html>