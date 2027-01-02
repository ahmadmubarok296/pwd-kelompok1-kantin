<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
$id_transaksi = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$status_pesan = isset($_GET["status"]) ? $_GET["status"] : "";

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

$hasil_detail = false;
$stmt_detail = null;

if ($role === "pembeli") {
    $sql_detail = "SELECT menu.nama_menu, menu.harga, kantin.nama_kantin,
                          detail_transaksi.jumlah, detail_transaksi.subtotal
                   FROM detail_transaksi
                   INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
                   INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                   WHERE detail_transaksi.id_transaksi = ?";
    $stmt_detail = mysqli_prepare($koneksi, $sql_detail);
    if ($stmt_detail) {
        mysqli_stmt_bind_param($stmt_detail, "i", $id_transaksi);
        mysqli_stmt_execute($stmt_detail);
        $hasil_detail = mysqli_stmt_get_result($stmt_detail);
    }
} else {
    $sql_detail = "SELECT menu.nama_menu, menu.harga, kantin.nama_kantin,
                          detail_transaksi.jumlah, detail_transaksi.subtotal
                   FROM detail_transaksi
                   INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
                   INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                   WHERE detail_transaksi.id_transaksi = ? AND kantin.id_penjual = ?";
    $stmt_detail = mysqli_prepare($koneksi, $sql_detail);
    if ($stmt_detail) {
        mysqli_stmt_bind_param($stmt_detail, "ii", $id_transaksi, $user_id);
        mysqli_stmt_execute($stmt_detail);
        $hasil_detail = mysqli_stmt_get_result($stmt_detail);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi | Sajira</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="no-print">
        <?php include "navbar.php"; ?>
    </div>

    <div class="container">
        <?php if ($status_pesan === "sukses") { ?>
            <p class="sukses no-print">Pesanan pre-order berhasil dibuat.</p>
        <?php } ?>

        <div class="struk-box">
            <h2>Detail Transaksi #<?php echo (int) $transaksi["id_transaksi"]; ?></h2>

            <p><strong>Pembeli:</strong> <?php echo htmlspecialchars($transaksi["nama_pembeli"]); ?></p>
            <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($transaksi["tanggal"]); ?></p>
            <p><strong>Jam Ambil:</strong> <?php echo htmlspecialchars($transaksi["jam_ambil"]); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($transaksi["status"]); ?></p>
            <p><strong>Catatan:</strong> <?php echo ($transaksi["catatan"] !== "") ? htmlspecialchars($transaksi["catatan"]) : "-"; ?></p>

            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kantin</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($hasil_detail) {
                        $no = 1;
                        while ($item = mysqli_fetch_assoc($hasil_detail)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($item["nama_menu"]); ?></td>
                                <td><?php echo htmlspecialchars($item["nama_kantin"]); ?></td>
                                <td>Rp <?php echo number_format((int) $item["harga"], 0, ",", "."); ?></td>
                                <td><?php echo (int) $item["jumlah"]; ?></td>
                                <td>Rp <?php echo number_format((int) $item["subtotal"], 0, ",", "."); ?></td>
                            </tr>
                        <?php }
                        mysqli_free_result($hasil_detail);
                    } ?>
                </tbody>
            </table>

            <p><strong>Total Transaksi: Rp <?php echo number_format((int) $transaksi["total"], 0, ",", "."); ?></strong></p>

            <div class="aksi-struk no-print">
                <button type="button" class="btn" onclick="window.print()">Cetak Struk</button>
                <a href="riwayat.php" class="btn">Kembali ke Riwayat</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
if ($stmt_detail) {
    mysqli_stmt_close($stmt_detail);
}
mysqli_close($koneksi);
?>
