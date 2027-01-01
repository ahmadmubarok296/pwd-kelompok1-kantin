<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? strtolower($_SESSION["role"]) : "";
if ($role !== "pembeli") {
    header("Location: menu.php");
    exit;
}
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
    <h2>Form Pemesanan Pre-Order</h2>

    <form id="form-transaksi" action="proses_transaksi.php" method="post">
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Kantin</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Nasi dan Chicken Karaage
                        <input type="hidden" name="id_menu[]" value="1">
                    </td>
                    <td>Kantin Mie Academy</td>
                    <td>
                        12000
                        <input type="hidden" name="harga[]" class="harga-item" value="12000">
                    </td>
                    <td>10</td>
                    <td>
                        <input type="number" name="jumlah[]" class="jumlah-item" value="0">
                    </td>
                    <td>
                        Rp <span class="subtotal-item">0</span>
                    </td>
                </tr>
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

</body>
</html>