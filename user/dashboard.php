<?php
include "../config/database.php";

// Proteksi user
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SESSION['role'] !== 'user') {
  header("Location: ../admin/dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard User</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container" style="width:700px">
  <h2>Dashboard User</h2>

  <p>Selamat datang di sistem peminjaman buku.</p>

  <h3>📚 Daftar Buku</h3>

  <table border="1" width="100%" cellpadding="10">
    <tr>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>

    <?php
    $buku = mysqli_query($conn, "SELECT * FROM buku");
    while ($b = mysqli_fetch_assoc($buku)) {
      echo "<tr>
        <td>$b[judul]</td>
        <td>$b[penulis]</td>
        <td>$b[stok]</td>
        <td>";

      if ($b['stok'] > 0) {
        echo "<a href='pinjam.php?id=$b[id]'>Pinjam</a>";
      } else {
        echo "Habis";
      }

      echo "</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
