<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";

if ($role !== "penjual") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: riwayat.php");
    exit;
}

$id_transaksi = isset($_POST["id_transaksi"]) ? (int) $_POST["id_transaksi"] : 0;
$status_baru = isset($_POST["status"]) ? trim($_POST["status"]) : "";
$status_valid = ["Diproses", "Siap Diambil", "Selesai"];

if ($id_transaksi <= 0 || !in_array($status_baru, $status_valid)) {
    mysqli_close($koneksi);
    header("Location: riwayat.php?status=gagal");
    exit;
}
?>
