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

$sql_cek = "SELECT transaksi.id_transaksi
            FROM transaksi
            INNER JOIN detail_transaksi ON transaksi.id_transaksi = detail_transaksi.id_transaksi
            INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
            INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
            WHERE transaksi.id_transaksi = ? AND kantin.id_penjual = ?
            LIMIT 1";
$stmt_cek = mysqli_prepare($koneksi, $sql_cek);

if (!$stmt_cek) {
    mysqli_close($koneksi);
    header("Location: riwayat.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt_cek, "ii", $id_transaksi, $user_id);
mysqli_stmt_execute($stmt_cek);
$hasil_cek = mysqli_stmt_get_result($stmt_cek);
$milik_penjual = ($hasil_cek && mysqli_num_rows($hasil_cek) > 0);
mysqli_stmt_close($stmt_cek);

if (!$milik_penjual) {
    mysqli_close($koneksi);
    header("Location: riwayat.php?status=tidak_diizinkan");
    exit;
}

$sql_update = "UPDATE transaksi SET status = ? WHERE id_transaksi = ?";
$stmt_update = mysqli_prepare($koneksi, $sql_update);

if (!$stmt_update) {
    mysqli_close($koneksi);
    header("Location: riwayat.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt_update, "si", $status_baru, $id_transaksi);
$berhasil = mysqli_stmt_execute($stmt_update);
mysqli_stmt_close($stmt_update);
mysqli_close($koneksi);

if ($berhasil) {
    header("Location: riwayat.php?status=status_diubah");
} else {
    header("Location: riwayat.php?status=gagal");
}
exit;
?>
