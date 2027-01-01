<?php
session_start();
if (isset($_GET['pesan']) && $_GET['pesan'] == "kosong") {
  echo "<script>alert('Semua formulir wajib diisi!!!');<script>";
}
if (isset($_GET['pesan']) && $_GET['pesan'] == "gagal") {
  echo "<script>alert('Username atau password salah');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Sistem Kantin</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-body">
  <div class="login">
    <h2 class="login-judul">Login Akun</h2>

    <form action="proses_login.php" method="post">
      <label for="username">Username : </label>
      <input type="text" name="username" id="username" required><br><br>

      <label for="password">Password : </label>
      <input type="password" name="password" id="password" required><br><br>

      <button type="submit">Login</button>
    </form>
    <p>Belum Punya Akun? <a href="register.php">Daftar Di Sini</a></p>
    <a href="index.php">Kembali ke dashboard</a>
  </div>
</body>

</html>