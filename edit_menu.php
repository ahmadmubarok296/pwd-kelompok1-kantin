<?php
require_once "auth.php";

$role    = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "Penjual") {
    header("Location: menu.php");
    exit;
}

require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id) || (int) $id <= 0) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=id_tidak_valid");
    exit;
}
$id_menu = (int) $id;

$sql = "SELECT menu.id_menu, menu.nama_menu, menu.harga, menu.status_menu, kantin.nama_kantin FROM menu
        INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
        WHERE menu.id_menu = ? AND kantin.id_penjual = ?
        LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    mysqli_close($koneksi);
    header("Location: menu.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "ii", $id_menu, $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

if (!$hasil || mysqli_num_rows($hasil) === 0) {
    if ($hasil) {
        mysqli_free_result($hasil);
    }
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: menu.php?status=tidak_ditemukan");
    exit;
}

$data = mysqli_fetch_assoc($hasil);
mysqli_free_result($hasil);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include "navbar.php"; ?>

    <div class="container">
        <h1>Edit Data Menu</h1>
        <p><a href="menu.php">Kembali ke Daftar Menu</a></p>

        <p id="pesan-error-menu" class="gagal" hidden></p>

        <form id="form-menu" class="form-box" action="proses_edit_menu.php" method="post">
            <input type="hidden" name="id_menu" value="<?php echo (int) $data["id_menu"]; ?>">

            <label for="nama_menu">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" maxlength="100"
                   value="<?php echo htmlspecialchars($data["nama_menu"]); ?>">

            <label for="nama_kantin">Nama Kantin</label>
            <input type="text" id="nama_kantin"
                   value="<?php echo htmlspecialchars($data["nama_kantin"]); ?>" readonly>

            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga"
                   value="<?php echo (int) $data["harga"]; ?>">

            <label for="status_menu">Status Menu</label>
            <select id="status_menu" name="status_menu">
                <option value="tersedia" <?php if ($data["status_menu"] === "tersedia") { echo "selected"; } ?>>Tersedia</option>
                <option value="habis" <?php if ($data["status_menu"] === "habis") { echo "selected"; } ?>>Habis</option>
            </select>

            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>