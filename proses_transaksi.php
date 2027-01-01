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

$detail_pesanan = [];
$total_bayar = 0;

$sql_menu = "SELECT menu.id_menu, menu.harga, menu.status_menu, kantin.status_buka
             FROM menu
             INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
             WHERE menu.id_menu = ?";
$stmt_menu = mysqli_prepare($koneksi, $sql_menu);

if (!$stmt_menu) {
    header("Location: transaksi.php?status=gagal");
    exit;
}

for ($i = 0; $i < count($item_terpilih); $i++) {
    $id_menu = $item_terpilih[$i]["id_menu"];
    $jumlah = $item_terpilih[$i]["jumlah"];

    mysqli_stmt_bind_param($stmt_menu, "i", $id_menu);
    mysqli_stmt_execute($stmt_menu);
    $hasil_menu = mysqli_stmt_get_result($stmt_menu);
    $data_menu = $hasil_menu ? mysqli_fetch_assoc($hasil_menu) : null;

    if (!$data_menu || $data_menu["status_menu"] !== "tersedia" || $data_menu["status_buka"] !== "buka") {
        mysqli_stmt_close($stmt_menu);
        mysqli_close($koneksi);
        header("Location: transaksi.php?status=tidak_tersedia");
        exit;
    }

    $harga = (int) $data_menu["harga"];
    $subtotal = $harga * $jumlah;
    $total_bayar = $total_bayar + $subtotal;

    $detail_pesanan[] = [
        "id_menu" => $id_menu,
        "jumlah" => $jumlah,
        "subtotal" => $subtotal
    ];
}

mysqli_stmt_close($stmt_menu);

$tanggal = date("Y-m-d");
$status_awal = "Diproses";

$sql_transaksi = "INSERT INTO transaksi (id_user, tanggal, jam_ambil, catatan, total, status)
                  VALUES (?, ?, ?, ?, ?, ?)";
$stmt_transaksi = mysqli_prepare($koneksi, $sql_transaksi);

if (!$stmt_transaksi) {
    mysqli_close($koneksi);
    header("Location: transaksi.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt_transaksi, "isssis", $id_user, $tanggal, $jam_ambil, $catatan, $total_bayar, $status_awal);
$simpan_transaksi = mysqli_stmt_execute($stmt_transaksi);
$id_transaksi = mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt_transaksi);

if (!$simpan_transaksi || $id_transaksi <= 0) {
    mysqli_close($koneksi);
    header("Location: transaksi.php?status=gagal");
    exit;
}

$sql_detail = "INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, subtotal)
               VALUES (?, ?, ?, ?)";
$stmt_detail = mysqli_prepare($koneksi, $sql_detail);

if (!$stmt_detail) {
    mysqli_close($koneksi);
    header("Location: transaksi.php?status=gagal");
    exit;
}

for ($i = 0; $i < count($detail_pesanan); $i++) {
    $id_menu = $detail_pesanan[$i]["id_menu"];
    $jumlah = $detail_pesanan[$i]["jumlah"];
    $subtotal = $detail_pesanan[$i]["subtotal"];

    mysqli_stmt_bind_param($stmt_detail, "iiii", $id_transaksi, $id_menu, $jumlah, $subtotal);
    if (!mysqli_stmt_execute($stmt_detail)) {
        mysqli_stmt_close($stmt_detail);
        mysqli_close($koneksi);
        header("Location: transaksi.php?status=gagal");
        exit;
    }
}

mysqli_stmt_close($stmt_detail);
mysqli_close($koneksi);

header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=sukses");
exit;
?>
