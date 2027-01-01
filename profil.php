<?php
require_once "auth.php";
require_once "koneksi.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT id_users, nama, username, password, role FROM users WHERE id_users = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "Data tidak ditemukan";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="profil-isi">
  <?php require_once "navbar.php" ?>

  <div class="profil">
    <h2>Profil pengguna</h2>
    <p class="deskripsi-profil">Informasi akun pengguna Sajira</p>

    <table>
      <tr>
        <th>INFORMASI</th>
        <th></th>
        <th>DATA</th>
      </tr>
      <tr>
        <th class="informasi">Nama</th>
        <th>:</th>
        <td><?php echo $data['nama'] ?></td>
      </tr>
      <tr>
        <th class="informasi">Username</th>
        <th>:</th>
        <td><?php echo $data['username'] ?></td>
      </tr>
      <tr>
        <th class="informasi">Status akun</th>
        <th>:</th>
        <td><?php echo $data['role'] ?></td>
      </tr>
    </table>
  </div>
</body>

</html>
<?php
mysqli_stmt_close($stmt);
?>