<?php
session_start();
if (isset($_GET['pesan']) && $_GET['pesan'] == "kosong") {
  echo "<script>alert('Semua formulir wajib diisi!!!');<script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>registrasi akun kantin</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="register-isi">
  <div class="register">
    <h2 class="register-judul">Daftar Akun Sajira</h2>

    <form action="proses_register.php" method="post">
      <label for="nama">Nama Lengkap :</label>
      <input type="text" name="nama" id="nama" required><br><br>

      <label for="username">Username :</label>
      <input type="text" name="username" id="username" required><br><br>

      <label for="password">Password :</label>
      <input type="password" name="password" id="password" required><br><br>

      <label for="role">Daftar Sebagai :</label>
      <select class="opsi" id="role" name="role" required>
        <option value="">-- Pilih jenis anggota --</option>
        <option value="Pembeli">Mahasiswa</option>
        <option value="Pembeli">Dosen</option>
        <option value="Penjual">Penjual</option>
      </select><br><br>

      <button type="submit">Buat Akun</button>
    </form>
    <p>Sudah Punya Akun? <a href="login.php">Login Di Sini</a></p>
    <a href="index.php">Kembali ke dashboard</a>
  </div>
</body>

</html>