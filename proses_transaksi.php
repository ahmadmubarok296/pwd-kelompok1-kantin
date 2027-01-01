<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
if ($role !== "pembeli") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi.php");
    exit;
}

$id_user = (int) $_SESSION["user_id"];
$jam_ambil = isset($_POST["jam_ambil"]) ? trim($_POST["jam_ambil"]) : "";
$catatan = isset($_POST["catatan"]) ? trim($_POST["catatan"]) : "";
$daftar_id_menu = isset($_POST["id_menu"]) && is_array($_POST["id_menu"]) ? $_POST["id_menu"] : [];
$daftar_jumlah = isset($_POST["jumlah"]) && is_array($_POST["jumlah"]) ? $_POST["jumlah"] : [];

if ($jam_ambil === "") {
    header("Location: transaksi.php?status=jam_kosong");
    exit;
}

$item_terpilih = [];
for ($i = 0; $i < count($daftar_id_menu); $i++) {
    $id_menu = (int) $daftar_id_menu[$i];
    $jumlah = isset($daftar_jumlah[$i]) ? (int) $daftar_jumlah[$i] : 0;

    if ($id_menu > 0 && $jumlah > 0) {
        $item_terpilih[] = [
            "id_menu" => $id_menu,
            "jumlah" => $jumlah
        ];
    }
}

if (count($item_terpilih) === 0) {
    header("Location: transaksi.php?status=kosong");
    exit;
}
?>
