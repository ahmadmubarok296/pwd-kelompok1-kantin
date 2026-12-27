<?php
require_once "auth.php";
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

$sql_dasar = "SELECT menu.id_menu, menu.nama_menu, kantin.nama_kantin, kantin.status_buka,
              menu.harga, menu.status_menu, menu.status_verifikasi, menu.catatan_admin FROM menu
              INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin";

if ($role === "penjual") {
    $sql = $sql_dasar . " WHERE kantin.id_penjual = " . $user_id . " ORDER BY menu.id_menu DESC";
} elseif ($role === "admin") {
    $sql = $sql_dasar . " ORDER BY menu.id_menu DESC";
} else {
    $sql = $sql_dasar . " WHERE menu.status_verifikasi = 'disetujui' ORDER BY menu.id_menu DESC";
}

$hasil  = mysqli_query($koneksi, $sql);
$jumlah = $hasil ? mysqli_num_rows($hasil) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Kantin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include "navbar.php"; ?>

    <div class="container">
        <h1>Daftar Menu Kantin</h1>

        <?php if ($status === "tambah_menunggu") { ?>
            <p class="sukses">Menu baru ditambahkan dan menunggu persetujuan admin.</p>
        <?php } elseif ($status === "tambah_sukses") { ?>
            <p class="sukses">Menu baru berhasil ditambahkan.</p>
        <?php } elseif ($status === "edit_menunggu") { ?>
            <p class="sukses">Perubahan menu disimpan dan menunggu persetujuan admin.</p>
        <?php } elseif ($status === "edit_sukses") { ?>
            <p class="sukses">Data menu berhasil diperbarui.</p>
        <?php } elseif ($status === "terhapus") { ?>
            <p class="sukses">Data menu berhasil dihapus.</p>
        <?php } elseif ($status === "gagal_hapus") { ?>
            <p class="gagal">Menu tidak bisa dihapus karena sudah pernah dipesan. Cukup ubah statusnya ke Habis lewat tombol Edit.</p>
        <?php } elseif ($status === "tidak_ditemukan") { ?>
            <p class="gagal">Data menu tidak ditemukan.</p>
        <?php } elseif ($status === "id_tidak_valid") { ?>
            <p class="gagal">ID menu tidak valid.</p>
        <?php } ?>

        <?php if ($role === "penjual" || $role === "admin") { ?>
            <div class="area-tambah">
                <a href="tambah_menu.php" class="btn">+ Tambah Menu</a>
            </div>
        <?php } ?>

        <?php if (!$hasil) { ?>
            <p class="gagal">Gagal mengambil data menu: <?php echo htmlspecialchars(mysqli_error($koneksi)); ?></p>
        <?php } elseif ($jumlah === 0) { ?>
            <p>Belum ada data menu.</p>
        <?php } else { ?>
            <p>Menampilkan <strong><?php echo $jumlah; ?></strong> menu:</p>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Nama Kantin</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <?php if ($role === "penjual" || $role === "admin") { ?>
                        <th>Verifikasi</th>
                        <th>Aksi</th>
                    <?php } ?>
                </tr>
                <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($baris["nama_menu"]); ?></td>
                        <td>
                            <?php echo htmlspecialchars($baris["nama_kantin"]); ?>
                            <?php if ($baris["status_buka"] === "tutup") { echo " (Tutup)"; } ?>
                        </td>
                        <td>Rp <?php echo number_format((int) $baris["harga"], 0, ",", "."); ?></td>
                        <td><?php echo ($baris["status_menu"] === "tersedia") ? "Tersedia" : "Habis"; ?></td>
                        <?php if ($role === "penjual" || $role === "admin") { ?>
                            <td>
                                <?php if ($baris["status_verifikasi"] === "disetujui") { ?>
                                    Disetujui
                                <?php } elseif ($baris["status_verifikasi"] === "ditolak") { ?>
                                    Ditolak
                                    <?php if ($baris["catatan_admin"] !== null && $baris["catatan_admin"] !== "") { ?>
                                        <br>Catatan: <?php echo htmlspecialchars($baris["catatan_admin"]); ?>
                                    <?php } ?>
                                <?php } else { ?>
                                    Menunggu
                                <?php } ?>
                            </td>
                            <td>
                                <a href="edit_menu.php?id=<?php echo (int) $baris["id_menu"]; ?>" class="btn btn-edit">Edit</a>
                                <form class="inline" action="hapus_menu.php" method="post"
                                      onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    <input type="hidden" name="id_menu" value="<?php echo (int) $baris["id_menu"]; ?>">
                                    <button type="submit" class="btn btn-hapus">Hapus</button>
                                </form>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </div>

    <script src="script.js"></script>
</body>
</html>
<?php
if ($hasil) {
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);
?>