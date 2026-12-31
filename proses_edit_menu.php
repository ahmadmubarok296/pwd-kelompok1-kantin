<?php
require_once "auth.php";

$role    = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "penjual") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit;
}

$id          = isset($_POST["id_menu"]) ? trim($_POST["id_menu"]) : "";
$nama_menu   = isset($_POST["nama_menu"]) ? trim($_POST["nama_menu"]) : "";
$harga_input = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
$status_menu = isset($_POST["status_menu"]) ? trim($_POST["status_menu"]) : "";

if ($id === "" || !ctype_digit($id) || (int) $id <= 0) {
    header("Location: menu.php?status=id_tidak_valid");
    exit;
}
$id_menu = (int) $id;

$errors = array();

if ($nama_menu === "") {
    $errors[] = "Nama menu wajib diisi.";
} elseif (strlen($nama_menu) > 100) {
    $errors[] = "Nama menu maksimal 100 karakter.";
}

if ($harga_input === "" || !ctype_digit($harga_input) || (int) $harga_input <= 0) {
    $errors[] = "Harga harus berupa angka bulat lebih dari 0.";
}

if ($status_menu !== "tersedia" && $status_menu !== "habis") {
    $errors[] = "Status menu tidak valid.";
}

if (empty($errors)) {
    require_once "koneksi.php";

    $sql_cek = "SELECT menu.id_menu FROM menu
                INNER JOIN kantin ON menu.id_kantin = kantin.id_kantin
                WHERE menu.id_menu = ? AND kantin.id_penjual = ?
                LIMIT 1";
    $stmt_cek = mysqli_prepare($koneksi, $sql_cek);

    if (!$stmt_cek) {
        $errors[] = "Gagal memeriksa kepemilikan menu: " . mysqli_error($koneksi);
    } else {
        mysqli_stmt_bind_param($stmt_cek, "ii", $id_menu, $user_id);
        mysqli_stmt_execute($stmt_cek);
        $hasil_cek = mysqli_stmt_get_result($stmt_cek);
        $ada       = $hasil_cek && mysqli_num_rows($hasil_cek) > 0;
        if ($hasil_cek) {
            mysqli_free_result($hasil_cek);
        }
        mysqli_stmt_close($stmt_cek);

        if (!$ada) {
            mysqli_close($koneksi);
            header("Location: menu.php?status=tidak_ditemukan");
            exit;
        }

        $harga = (int) $harga_input;
        $sql   = "UPDATE menu SET nama_menu = ?, harga = ?, status_menu = ? WHERE id_menu = ?";
        $stmt  = mysqli_prepare($koneksi, $sql);

        if (!$stmt) {
            $errors[] = "Gagal menyiapkan pembaruan: " . mysqli_error($koneksi);
        } else {
            mysqli_stmt_bind_param($stmt, "sisi", $nama_menu, $harga, $status_menu, $id_menu);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: menu.php?status=edit_sukses");
                exit;
            } else {
                $errors[] = "Gagal memperbarui menu: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gagal Mengubah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include "navbar.php"; ?>

    <div class="container">
        <h1>Perubahan Gagal Disimpan</h1>
        <div class="gagal">
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
        <p>
            <a href="edit_menu.php?id=<?php echo $id_menu; ?>" class="btn">Kembali ke form edit</a>
            <a href="menu.php">Daftar Menu</a>
        </p>
    </div>
</body>
</html>