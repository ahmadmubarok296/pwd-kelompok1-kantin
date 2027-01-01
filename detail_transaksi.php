<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
$id_transaksi = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($role !== "pembeli" && $role !== "penjual") {
    header("Location: menu.php");
    exit;
}

if ($id_transaksi <= 0) {
    header("Location: riwayat.php");
    exit;
}

$transaksi = null;

if ($role === "pembeli") {
    $sql_header = "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.jam_ambil,
                          transaksi.catatan, transaksi.total, transaksi.status,
                          users.nama AS nama_pembeli
                   FROM transaksi
                   INNER JOIN users ON transaksi.id_user = users.id_users
                   WHERE transaksi.id_transaksi = ? AND transaksi.id_user = ?";
    $stmt_header = mysqli_prepare($koneksi, $sql_header);
    if ($stmt_header) {
        mysqli_stmt_bind_param($stmt_header, "ii", $id_transaksi, $user_id);
        mysqli_stmt_execute($stmt_header);
        $hasil_header = mysqli_stmt_get_result($stmt_header);
        $transaksi = $hasil_header ? mysqli_fetch_assoc($hasil_header) : null;
        mysqli_stmt_close($stmt_header);
    }
} else {
    $sql_header = "SELECT DISTINCT transaksi.id_transaksi, transaksi.tanggal, transaksi.jam_ambil,
                                   transaksi.catatan, transaksi.total, transaksi.status,
                                   users.nama AS nama_pembeli
                   FROM transaksi
                   INNER JOIN users ON transaksi.id_user = users.id_users
                   INNER JOIN detail_transaksi ON transaksi.id_transaksi = detail_transaksi.id_transaksi
                   INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
                   INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                   WHERE transaksi.id_transaksi = ? AND kantin.id_penjual = ?";
    $stmt_header = mysqli_prepare($koneksi, $sql_header);
    if ($stmt_header) {
        mysqli_stmt_bind_param($stmt_header, "ii", $id_transaksi, $user_id);
        mysqli_stmt_execute($stmt_header);
        $hasil_header = mysqli_stmt_get_result($stmt_header);
        $transaksi = $hasil_header ? mysqli_fetch_assoc($hasil_header) : null;
        mysqli_stmt_close($stmt_header);
    }
}

if (!$transaksi) {
    mysqli_close($koneksi);
    header("Location: riwayat.php?status=tidak_diizinkan");
    exit;
}
?>
