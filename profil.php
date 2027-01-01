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
</head>
<body>
  <?php require_once "navbar.php" ?>
  <h2>Profil pengguna</h2>
  <p>Informasi akun pengguna Sajira</p>

  <table>
    <tr>
      <th>Nama</th>
      <th>:</th>
      <td><?php echo $data['nama'] ?></td>
    </tr>
    <tr>
      <th>Username</th>
      <th>:</th>
      <td><?php echo $data['username'] ?></td>
    </tr>
    <tr>
      <th>Status akun</th>
      <th>:</th>
      <td><?php echo $data['role'] ?></td>
    </tr>
  </table>
</body>
</html>
<?php 
mysqli_stmt_close($stmt);
?>