<?php
require_once "auth.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role !== "penjual" && $role !== "admin") {
    header("Location: menu.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_menu.php");
    exit;
}

$nama_menu       = isset($_POST["nama_menu"])   ? trim($_POST["nama_menu"])   : "";
$id_kantin_input = isset($_POST["id_kantin"])   ? trim($_POST["id_kantin"])   : "";
$harga           = isset($_POST["harga"])       ? trim($_POST["harga"])       : "";
$status_menu     = isset($_POST["status_menu"]) ? trim($_POST["status_menu"]) : "";

// validasi di sisi server
$daftar_status = array("tersedia", "habis");
$errors        = array();

// validasi nama menu
if (empty($nama_menu)) {
    $errors[] = "Nama menu tidak boleh kosong.";
} elseif (strlen($nama_menu) > 100) {
    $errors[] = "Nama menu maksimal 100 karakter.";
}

// validasi harga
if ($harga === "") {
    $errors[] = "Harga tidak boleh kosong.";
} elseif (!ctype_digit($harga) || (int) $harga <= 0) {
    $errors[] = "Harga harus berupa angka lebih dari 0.";
}

// validasi status menu
if (empty($status_menu)) {
    $errors[] = "Status menu wajib dipilih.";
} elseif (!in_array($status_menu, $daftar_status, true)) {
    $errors[] = "Status menu tidak valid.";
}

// validasi kantin
if ($role === "admin") {
    if ($id_kantin_input === "") {
        $errors[] = "Kantin wajib dipilih.";
    } elseif (!ctype_digit($id_kantin_input) || (int) $id_kantin_input <= 0) {
        $errors[] = "Kantin tidak valid.";
    }
}

// menyimpan ke database jika tidak ada eror
$berhasil        = false;
$pesan_db        = "";
$status          = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $id_kantin = 0;

    if ($role === "penjual") {
        $sql_kantin  = "SELECT id_kantin FROM kantin WHERE id_penjual = ? LIMIT 1";
        $stmt_kantin = mysqli_prepare($koneksi, $sql_kantin);

        if ($stmt_kantin) {
            mysqli_stmt_bind_param($stmt_kantin, "i", $user_id);

            if (mysqli_stmt_execute($stmt_kantin)) {
                $hasil_kantin = mysqli_stmt_get_result($stmt_kantin);
                $data_kantin = $hasil_kantin ? mysqli_fetch_assoc($hasil_kantin) : null;

                if ($data_kantin) {
                    $id_kantin = (int) $data_kantin["id_kantin"];
                } else {
                    $errors[] = "Akun penjual anda belum terhubung ke data kantin.";
                }

                if ($hasil_kantin) {
                    mysqli_free_result($hasil_kantin);
                }
            } else {
                $pesan_db = mysqli_stmt_error($stmt_kantin);
            } 
            mysqli_stmt_close($stmt_kantin);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    } else {
        $id_kantin_cek = (int) $id_kantin_input;
        $sql_kantin = "SELECT id_kantin FROM kantin WHERE id_kantin = ? LIMIT 1";
        $stmt_kantin = mysqli_prepare($koneksi, $sql_kantin);

        if ($stmt_kantin) {
            mysqli_stmt_bind_param($stmt_kantin,"i", $id_kantin_cek);

            if (mysqli_stmt_execute($stmt_kantin)) {
                $hasil_kantin = mysqli_stmt_get_result($stmt_kantin);
                $data_kantin = $hasil_kantin ? mysqli_fetch_assoc($hasil_kantin) : null;

                if ($data_kantin) {
                    $id_kantin = $id_kantin_cek;
                } else {
                    $errors[] = "Kantin yang dipilih tidak ditemukan.";
                }

                if ($hasil_kantin) {
                    mysqli_free_result($hasil_kantin);
                }
            } else {
                $pesan_db = mysqli_stmt_error($stmt_kantin);
            }
            mysqli_stmt_close($stmt_kantin);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }

    if (empty($errors) && $pesan_db === "") {
        $harga_int = (int) $harga;

        if ($role === "penjual") {
            $status_verifikasi = "menunggu";
            $status = "tambah_menunggu";
        } else {
            $status_verifikasi = "disetujui";
            $status = "tambah_sukses";
        }

        $sql = "INSERT INTO menu (id_kantin, nama_menu, harga, status_menu, status_verifikasi) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "isiss",
                $id_kantin,
                $nama_menu,
                $harga_int,
                $status_menu,
                $status_verifikasi
            );

            if (mysqli_stmt_execute($stmt)) {
                $berhasil = true;
            } else {
                $pesan_db = mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: menu.php?status=" . $status);
        exit;
    }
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
        <?php if (!empty($errors)) { ?>
        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat disimpan. Tolong perbaiki kesalahan:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
        <?php } else { ?>
            <h1>Data Gagal Disimpan</h1>
            <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
            <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } ?>
        <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
    </div>
</body>
</html>