<?php
// require_once "auth.php";
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan | Sajira</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Form Pemesanan Pre-Order</h2>

    <form id="form-transaksi"action="proses_transaksi.php" method="post">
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
        </table>
    </form>

</body>
</html>