<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$cek_login = isset($_SESSION['user_id']);
$nama = $_SESSION['nama'] ?? "";
$role = $_SESSION['role'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <style>
    body {
      margin: 0px;
      padding: 0px;
    }
  </style>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="navbar">
    <p class="logo">Sajira</p>
    <div class="menu">
      <?php if ($cek_login) { ?>

        <a href="menu.php">Menu</a>

        <?php if ($role == "Pembeli") { ?>
          <a href="transaksi.php">Pesan Pre-Order</a>
          <a href="riwayat.php">Riwayat Pesanan</a>
        <?php } ?>

        <a href="profil.php">Profil</a>

        <p>Halo, <?php echo htmlspecialchars($nama) ?></p>
        <form action="logout.php" method="post" onsubmit="return logout()">
          <button type="submit">Logout</button>
        </form>
      <?php } else { ?>
        <a href="transaksi.php">Pesan Pre-Order</a>
        <a href="index.php">Beranda</a>
        <a href="login.php">Login</a>
        <a href="register.php">Daftar</a>
      <?php } ?>
    </div>
  </div>
  <script src="js/script.js"></script>
</body>

</html>