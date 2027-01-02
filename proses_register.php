<?php
require_once "koneksi.php";

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : "";
$username = isset($_POST['username']) ? trim($_POST['username']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";
$role = isset($_POST['role']) ? trim($_POST['role']) : "";

if (empty($nama) || empty($username) || empty($password) || empty($role)) {
  header("Location: register.php?pesan=kosong");
  exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(nama, username, password, role) VALUES(?,?,?,?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $role);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="hasil-registrasi-isi">
  <div class="hasil-registrasi">
    <?php
    if (mysqli_stmt_execute($stmt)) {
      echo "<p class='pesan-berhasil'>User : " . htmlspecialchars($nama) . " Berhasil Dibuat</p>";
    } else {
      echo "<p class='pesan-gagal'>Gagal : " . htmlspecialchars(mysqli_stmt_error($stmt)) . "</p>";
    }
    ?>
    <br><br>
    <div class="hasil-link">
      <a href="login.php">Masuk Ke Menu Login</a>
      <a href="register.php">Kembali Ke Registrasi</a>
    </div>
  </div>
</body>

</html>