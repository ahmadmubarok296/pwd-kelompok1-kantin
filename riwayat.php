<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = (int) $_SESSION["user_id"];
$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
$tanggal = isset($_GET["tanggal"]) ? trim($_GET["tanggal"]) : "";
$status_pesan = isset($_GET["status"]) ? $_GET["status"] : "";

if ($role !== "pembeli" && $role !== "penjual") {
    header("Location: menu.php");
    exit;
}

$hasil = false;
$stmt = null;

if ($role === "pembeli") {
    if ($tanggal !== "") {
        $sql = "SELECT id_transaksi, tanggal, jam_ambil, catatan, total, status
                FROM transaksi
                WHERE id_user = ? AND tanggal = ?
                ORDER BY id_transaksi DESC";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "is", $user_id, $tanggal);
        }
    } else {
        $sql = "SELECT id_transaksi, tanggal, jam_ambil, catatan, total, status
                FROM transaksi
                WHERE id_user = ?
                ORDER BY id_transaksi DESC";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $user_id);
        }
    }
} else {
    if ($tanggal !== "") {
        $sql = "SELECT DISTINCT transaksi.id_transaksi, transaksi.tanggal, transaksi.jam_ambil,
                                transaksi.catatan, transaksi.total, transaksi.status,
                                users.nama AS nama_pembeli
                FROM transaksi
                INNER JOIN users ON transaksi.id_user = users.id_users
                INNER JOIN detail_transaksi ON transaksi.id_transaksi = detail_transaksi.id_transaksi
                INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
                INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                WHERE kantin.id_penjual = ? AND transaksi.tanggal = ?
                ORDER BY transaksi.id_transaksi DESC";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "is", $user_id, $tanggal);
        }
    } else {
        $sql = "SELECT DISTINCT transaksi.id_transaksi, transaksi.tanggal, transaksi.jam_ambil,
                                transaksi.catatan, transaksi.total, transaksi.status,
                                users.nama AS nama_pembeli
                FROM transaksi
                INNER JOIN users ON transaksi.id_user = users.id_users
                INNER JOIN detail_transaksi ON transaksi.id_transaksi = detail_transaksi.id_transaksi
                INNER JOIN menu ON detail_transaksi.id_menu = menu.id_menu
                INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                WHERE kantin.id_penjual = ?
                ORDER BY transaksi.id_transaksi DESC";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $user_id);
        }
    }
}

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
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

        <?php if ($status_pesan === "status_diubah") { ?>
            <p class="sukses">Status pesanan berhasil diperbarui.</p>
        <?php } elseif ($status_pesan === "tidak_diizinkan") { ?>
            <p class="gagal">Anda tidak memiliki akses untuk mengubah pesanan ini.</p>
        <?php } elseif ($status_pesan === "gagal") { ?>
            <p class="gagal">Gagal memperbarui status pesanan.</p>
        <?php } ?>

        <form action="riwayat.php" method="get" class="filter-tanggal">
            <label for="tanggal">Filter Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggal); ?>">
            <button type="submit" class="btn">Filter</button>
            <a href="riwayat.php" class="btn">Reset</a>
        </form>

        <?php if (!$hasil) { ?>
            <p class="gagal">Gagal mengambil data riwayat pesanan.</p>
        <?php } elseif ($jumlah_data === 0) { ?>
            <p>Belum ada data pesanan.</p>
        <?php } else { ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <?php if ($role === "penjual") { ?>
                            <th>Pembeli</th>
                        <?php } ?>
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
                            <?php if ($role === "penjual") { ?>
                                <td><?php echo htmlspecialchars($baris["nama_pembeli"]); ?></td>
                            <?php } ?>
                            <td><?php echo htmlspecialchars($baris["tanggal"]); ?></td>
                            <td><?php echo htmlspecialchars($baris["jam_ambil"]); ?></td>
                            <td><?php echo htmlspecialchars($baris["catatan"]); ?></td>
                            <td>Rp <?php echo number_format((int) $baris["total"], 0, ",", "."); ?></td>
                            <td><?php echo htmlspecialchars($baris["status"]); ?></td>
                            <td>
                                <a href="detail_transaksi.php?id=<?php echo (int) $baris["id_transaksi"]; ?>" class="btn">Detail</a>
                                <?php if ($role === "penjual") { ?>
                                    <form class="inline" action="update_status.php" method="post">
                                        <input type="hidden" name="id_transaksi" value="<?php echo (int) $baris["id_transaksi"]; ?>">
                                        <select name="status">
                                            <option value="Diproses" <?php if ($baris["status"] === "Diproses") { echo "selected"; } ?>>Diproses</option>
                                            <option value="Siap Diambil" <?php if ($baris["status"] === "Siap Diambil") { echo "selected"; } ?>>Siap Diambil</option>
                                            <option value="Selesai" <?php if ($baris["status"] === "Selesai") { echo "selected"; } ?>>Selesai</option>
                                        </select>
                                        <button type="submit" class="btn">Simpan</button>
                                    </form>
                                <?php } ?>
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
