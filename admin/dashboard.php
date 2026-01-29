<?php
include "../config/database.php";

// Proteksi admin
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SESSION['role'] !== 'admin') {
  header("Location: ../user/dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container">
  <h2>Dashboard Admin</h2>

  <p>Selamat datang, <b>Admin</b></p>

  <ul>
    <li><a href="buku.php">📚 Kelola Buku</a></li>
    <li><a href="anggota.php">👥 Kelola Anggota</a></li>
  </ul>
</div>

</body>
</html>
