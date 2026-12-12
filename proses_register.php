<?php
require_once "koneksi.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(nama, username, password, role) VALUES(?,?,?,?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $role);

if (mysqli_stmt_execute($stmt)) {
  echo "User : " . htmlspecialchars($nama) . " Berhasil Dibuat";
} else {
  echo "Gagal : " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <br><br>
  <a href="login.php">Masuk Ke Menu Login</a> ||
  <a href="register.php">Kembali Ke Registrasi</a>
</body>

</html>