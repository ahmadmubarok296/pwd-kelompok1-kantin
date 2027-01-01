<?php
require_once "auth.php";

$role    = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "penjual") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit;
}

$id = isset($_POST["id_menu"]) ? trim($_POST["id_menu"]) : "";
if ($id === "" || !ctype_digit($id) || (int) $id <= 0) {
    header("Location: menu.php?status=id_tidak_valid");
    exit;
}
$id_menu = (int) $id;

require_once "koneksi.php";

$sql_cek = "SELECT menu.id_menu FROM menu
            INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
            WHERE menu.id_menu = ? AND kantin.id_penjual = ?
            LIMIT 1";
$stmt_cek = mysqli_prepare($koneksi, $sql_cek);

if (!$stmt_cek) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt_cek, "ii", $id_menu, $user_id);
mysqli_stmt_execute($stmt_cek);
$hasil_cek = mysqli_stmt_get_result($stmt_cek);
$ada       = $hasil_cek && mysqli_num_rows($hasil_cek) > 0;
if ($hasil_cek) {
    mysqli_free_result($hasil_cek);
}
mysqli_stmt_close($stmt_cek);

if (!$ada) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=tidak_ditemukan");
    exit;
}

$sql_detail  = "SELECT id_detail FROM detail_transaksi WHERE id_menu = ? LIMIT 1";
$stmt_detail = mysqli_prepare($koneksi, $sql_detail);

if (!$stmt_detail) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt_detail, "i", $id_menu);
mysqli_stmt_execute($stmt_detail);
$hasil_detail  = mysqli_stmt_get_result($stmt_detail);
$sudah_dipesan = $hasil_detail && mysqli_num_rows($hasil_detail) > 0;
if ($hasil_detail) {
    mysqli_free_result($hasil_detail);
}
mysqli_stmt_close($stmt_detail);

if ($sudah_dipesan) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=gagal_hapus");
    exit;
}

$sql  = "DELETE FROM menu WHERE id_menu = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id_menu);
if (mysqli_stmt_execute($stmt)) {
    $tujuan = "menu.php?status=terhapus";
} else {
    $tujuan = "menu.php?status=gagal_hapus";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header("Location: " . $tujuan);
exit;