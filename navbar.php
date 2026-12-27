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
</head>
<body>
  <div>
    <?php if ($cek_login) { ?>
    <p>Sajira</p>

    <?php if ($role == "Pembeli") { ?>
    <a href="transaksi.php">Pesan Pre-Order</a>
    <a href="riwayat.php">Riwayat Pesanan</a>
    <?php } ?>

    <?php if ($role == "Administrator") { ?>
    <a href="kelola_kantin.php">Kelola Kantin</a>
    <a href="verifikasi_menu.php">verifikasi Menu</a>
    <?php } ?>

    <a href="profil.php">Profil</a>

    <p>Halo, <?php echo htmlspecialchars($nama) ?></p>
    <form action="logout.php" method="post">
      <button type="submit">Logout</button>
    </form>
    <?php } else { ?>
    <p>Sajira</p>
    <a href="index.php">Beranda</a>
    <a href="login.php">Login</a>
    <a href="register.php">Daftar</a>
    <?php } ?>
  </div>
</body>
</html>