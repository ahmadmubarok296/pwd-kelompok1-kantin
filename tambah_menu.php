<?php
require_once "auth.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "penjual" && $role !== "admin") {
    header("Location: menu.php");
    exit;
}

require_once "koneksi.php";

$kantin_penjual = null;
$daftar_kantin  = [];
$pesan_db       = "";

if ($role === "penjual") {
    $sql = "SELECT id_kantin, nama_kantin FROM kantin WHERE id_penjual = ? LIMIT 1";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        if (mysqli_stmt_execute($stmt)) {
            $hasil = mysqli_stmt_get_result($stmt);
            if ($hasil) {
                $kantin_penjual = mysqli_fetch_assoc($hasil);
                mysqli_free_result($hasil);
            }else {
                $pesan_db = mysqli_error($koneksi);
            }
        }else {
            $pesan_db = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }else {
        $pesan_db = mysqli_error($koneksi);
    }
}else {
    // admin mengambil seluruh daftar kantin untuk dropdown
    $sql_kantin = "SELECT id_kantin, nama_kantin FROM kantin ORDER BY nama_kantin ASC";
    $hasil_kantin = mysqli_query($koneksi, $sql_kantin);

    if ($hasil_kantin) {
        while ($kantin = mysqli_fetch_assoc($hasil_kantin)) {
            $daftar_kantin[] = $kantin;
        }
        mysqli_free_result($hasil_kantin);
    }else {
        $pesan_db = mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>
    <div class="container">
        <h1>Tambah Menu Baru</h1>
        <p><a href="menu.php">Kembali ke Daftar Menu</a></p>

        <?php if ($pesan_db !== "") { ?>
            <p class="gagal">Gagal mengambil data kantin: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } elseif ($role === "penjual" && !$kantin_penjual) { ?>
            <p class="gagal">Akun penjual Anda belum terhubung ke data kantin mana pun. Hubungi admin.</p>
        <?php } elseif ($role === "admin" && empty($daftar_kantin)) { ?>
            <p class="gagal">Belum ada data kantin. Tambahkan data kantin terlebih dahulu sebelum menambahkan menu.</p>
        <?php } else { ?>
            <?php if ($role === "penjual") { ?>
                <p>Menu baru yang ditambahkan akan menunggu persetujuan admin terlebih dahulu sebelum muncul ke pembeli.</p>
        <?php } ?>

        <!-- untuk pesan error dari js-->
        <p id="pesan-error-menu" class="gagal" hidden></p>

        <form id="form-menu" class="form-box" action="proses_tambah_menu.php" method="post">
            <label for="nama_menu">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" maxlength="100" placeholder="Contoh: Nasi Goreng">

            <?php if ($role === "penjual") { ?>
                <label for="nama_kantin">Kantin</label>
                <input type="text" id="nama_kantin" value="<?php echo htmlspecialchars($kantin_penjual["nama_kantin"]); ?>" readonly>
            <?php } else { ?>
            <label for="id_kantin">Kantin</label>
            <select id="id_kantin" name="id_kantin">
                <option value="">-- Pilih Kantin --</option>
                <?php foreach ($daftar_kantin as $kantin) { ?>
                    <option value="<?php echo (int) $kantin["id_kantin"]; ?>">
                        <?php echo htmlspecialchars($kantin["nama_kantin"]); ?>
                    </option>
                <?php } ?>
            </select>
            <?php } ?>

            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" placeholder="Contoh: 12000">

            <label for="status_menu">Status Menu</label>
            <select id="status_menu" name="status_menu">
                <option value="tersedia">Tersedia</option>
                <option value="habis">Habis</option>
            </select>

            <button type="submit" class="btn">Simpan Menu</button>
        </form>
        <?php } ?>
    </div>

    <script src="script.js"></script>
</body>
</html>
<?php
mysqli_close($koneksi);
?>