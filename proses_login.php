<?php
session_start();
require_once "koneksi.php";

$username = isset($_POST['username']) ? trim($_POST['username']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";

if (empty($username) || empty($password)) {
  header("Location: login.php?pesan=kosong");
  exit;
}

$sql = "SELECT id_users, nama, username, password, role FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {
  session_regenerate_id(true);

  $_SESSION['user_id'] = $user['id_users'];
  $_SESSION['nama'] = $user['nama'];
  $_SESSION['username'] = $user['username'];
  $_SESSION['role'] = $user['role'];

  if ($user['role'] == 'Pembeli') {
    header("Location: menu.php");
    exit;
  }

  if ($user['role'] == 'Penjual') {
    header("Location: kelola_kantin.php");
    exit;
  }

  if ($user['role'] == 'Administrator') {
    header("Location: menu.php");
    exit;
  }
}

header("Location: login.php?pesan=gagal");
exit;
