<?php
require_once "auth.php";
require_once "koneksi.php";

$id_penjual = $_SESSION['user_id'];

$nama = $_POST['nama'];
$status = $_POST['status'];

$sql = "SELECT id_kantin FROM kantin WHERE id_penjual = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_penjual);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kantin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$kantin) {
  $sql = "INSERT INTO kantin (id_penjual, nama_kantin, status_buka)VALUES (?, ?, ?)";
  $stmt = mysqli_prepare($koneksi, $sql);

  mysqli_stmt_bind_param($stmt, "iss", $id_penjual, $nama, $status);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: kelola_kantin.php");
  exit;
} else {
  $id_kantin = $kantin["id_kantin"];

  $sql = "UPDATE kantin SET nama_kantin = ?, status_buka = ? WHERE id_kantin = ? AND id_penjual = ?";
  $stmt = mysqli_prepare($koneksi, $sql);
  mysqli_stmt_bind_param($stmt, "ssii", $nama, $status, $id_kantin, $id_penjual);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: kelola_kantin.php");
  exit;
}
