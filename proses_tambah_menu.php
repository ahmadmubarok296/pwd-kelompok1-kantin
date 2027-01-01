<?php
require_once "auth.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "Penjual") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_menu.php");
    exit;
}

$nama_menu       = isset($_POST["nama_menu"])   ? trim($_POST["nama_menu"])   : "";
$harga           = isset($_POST["harga"])       ? trim($_POST["harga"])       : "";
$status_menu     = isset($_POST["status_menu"]) ? trim($_POST["status_menu"]) : "";

$errors        = array();

if ($nama_menu === "") {
    $errors[] = "Nama menu tidak boleh kosong.";
} elseif (strlen($nama_menu) > 100) {
    $errors[] = "Nama menu maksimal 100 karakter.";
}

if ($harga === "" || !ctype_digit($harga) || (int) $harga <= 0) {
    $errors[] = "Harga harus berupa angka lebih dari 0.";
}

if ($status_menu !== "tersedia" && $status_menu !== "habis") {
    $errors[] = "Status menu tidak valid.";
}

if (empty($errors)) {
    require_once "koneksi.php";

        $sql_kantin  = "SELECT id_kantin FROM kantin WHERE id_penjual = ? LIMIT 1";
        $stmt_kantin = mysqli_prepare($koneksi, $sql_kantin);
        $kantin      = null;

        if (!$stmt_kantin) {
            $errors[] = "Gagal memeriksa data kantin: " . mysqli_error($koneksi);
        } else {
            mysqli_stmt_bind_param($stmt_kantin, "i", $user_id);
            mysqli_stmt_execute ($stmt_kantin);
            $hasil_kantin = mysqli_stmt_get_result($stmt_kantin);
            if ($hasil_kantin) {
                $kantin = mysqli_fetch_assoc($hasil_kantin);
                mysqli_free_result($hasil_kantin);
            }
            mysqli_stmt_close($stmt_kantin);
    if (!$kantin) {
        $errors[] = "Akun penjual anda belum memiliki kantin. Buat kantin terlebih dahulu di halaman kelola kantin.";
    } else {
        $id_kantin = (int) $kantin["id_kantin"];
        $harga_int = (int) $harga;

        $sql = "INSERT INTO menu (id_kantin, nama_menu, harga, status_menu) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if (!$stmt) {
            $errors[] = "Gagal menyiapkan penyimpanan: " . mysqli_error($koneksi);
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "isis",
                $id_kantin,
                $nama_menu,
                $harga_int,
                $status_menu
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: menu.php?status=tambah_sukses");
                exit; 
            } else {
                $errors[] = "Gagal menyimpan menu: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <h1>Menu Gagal Disimpan</h1>
        <div class="gagal">
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
        <p>
            <a href="tambah_menu.php" class="btn">Kembali ke form tambah</a>
            <a href="kelola_kantin.php">Kelola Kantin</a>
        </p>
    </div>
</body>
</html>