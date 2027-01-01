<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
if ($role !== "pembeli") {
    header("Location: menu.php");
    exit;
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT menu.id_menu, menu.nama_menu, menu.harga, menu.status_menu,
               kantin.nama_kantin, kantin.status_buka
        FROM menu
        INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
        ORDER BY kantin.nama_kantin ASC, menu.nama_menu ASC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah_menu = $hasil ? mysqli_num_rows($hasil) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Pre-Order | Sajira</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <h2>Form Pemesanan Pre-Order</h2>

        <?php if ($status === "kosong") { ?>
            <p class="gagal">Pilih minimal 1 menu dengan jumlah lebih dari 0.</p>
        <?php } elseif ($status === "jam_kosong") { ?>
            <p class="gagal">Jam pengambilan wajib diisi.</p>
        <?php } elseif ($status === "tidak_tersedia") { ?>
            <p class="gagal">Ada menu yang sudah habis atau kantin sedang tutup.</p>
        <?php } elseif ($status === "gagal") { ?>
            <p class="gagal">Pesanan gagal disimpan. Silakan coba lagi.</p>
        <?php } ?>

    <?php if (!$hasil) { ?>
        <p>Gagal mengambil data menu: <?php echo htmlspecialchars(mysqli_error($koneksi)); ?></p>
    <?php } elseif ($jumlah_menu === 0) { ?>
        <p>Belum ada menu yang tersedia.</p>
    <?php } else { ?>
        <form id="form-transaksi" action="proses_transaksi.php" method="post">
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kantin</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($baris = mysqli_fetch_assoc($hasil)) {
                        $tidak_tersedia = ($baris["status_menu"] !== "tersedia" || $baris["status_buka"] !== "buka");
                    ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($baris["nama_menu"]); ?>
                                <input type="hidden" name="id_menu[]" value="<?php echo (int) $baris["id_menu"]; ?>">
                            </td>
                            <td>
                                <?php echo htmlspecialchars($baris["nama_kantin"]); ?>
                                <?php if ($baris["status_buka"] === "tutup") { echo " (Tutup)"; } ?>
                            </td>
                            <td>
                                Rp <?php echo number_format((int) $baris["harga"], 0, ",", "."); ?>
                                <input type="hidden" name="harga[]" class="harga-item" value="<?php echo (int) $baris["harga"]; ?>">
                            </td>
                            <td>
                                <?php echo ($baris["status_menu"] === "tersedia") ? "Tersedia" : "Habis"; ?>
                            </td>
                            <td>
                                <?php if ($tidak_tersedia) { ?>
                                    <input type="number" name="jumlah[]" class="jumlah-item" value="0" min="0" max="0" readonly>
                                <?php } else { ?>
                                    <input type="number" name="jumlah[]" class="jumlah-item" value="0" min="0">
                                <?php } ?>
                            </td>
                            <td>
                                Rp <span class="subtotal-item">0</span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <br>
            <label for="jam_ambil">Jam Pengambilan:</label><br>
            <input type="time" id="jam_ambil" name="jam_ambil"><br><br>

            <label for="catatan">Catatan Tambahan:</label><br>
            <textarea id="catatan" name="catatan" rows="2" placeholder="Contoh: Tidak pedas"></textarea><br>

            <p><strong>Total Bayar: Rp <span id="total-harga">0</span></strong></p>

            <button type="submit" name="pesan">Kirim Pesanan</button>
        </form>
        <?php mysqli_free_result($hasil); ?>
    <?php } ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
<?php mysqli_close($koneksi); ?>
