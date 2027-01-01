<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";

if ($role !== "pembeli" && $role !== "penjual") {
    header("Location: menu.php");
    exit;
}

$hasil = false;
$stmt = null;

if ($role === "pembeli") {
    $sql = "SELECT id_transaksi, tanggal, jam_ambil, catatan, total, status
            FROM transaksi
            WHERE id_user = ?
            ORDER BY id_transaksi DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
    }
}

$jumlah_data = $hasil ? mysqli_num_rows($hasil) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($role === "penjual") ? "Pesanan Masuk" : "Riwayat Pesanan"; ?> | Sajira</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <h2><?php echo ($role === "penjual") ? "Daftar Pesanan Masuk" : "Riwayat Pesanan Saya"; ?></h2>

        <?php if (!$hasil) { ?>
            <p class="gagal">Gagal mengambil data riwayat pesanan.</p>
        <?php } elseif ($jumlah_data === 0) { ?>
            <p>Belum ada data pesanan.</p>
        <?php } else { ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Ambil</th>
                        <th>Catatan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($baris["tanggal"]); ?></td>
                            <td><?php echo htmlspecialchars($baris["jam_ambil"]); ?></td>
                            <td><?php echo htmlspecialchars($baris["catatan"]); ?></td>
                            <td>Rp <?php echo number_format((int) $baris["total"], 0, ",", "."); ?></td>
                            <td><?php echo htmlspecialchars($baris["status"]); ?></td>
                            <td>
                                <a href="detail_transaksi.php?id=<?php echo (int) $baris["id_transaksi"]; ?>" class="btn">Detail</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>

</body>
</html>
<?php
if ($hasil) {
    mysqli_free_result($hasil);
}
if ($stmt) {
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
?>
