<?php
include "../config/database.php";

// Proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
  header("Location: ../auth/login.php");
  exit;
}

// Hapus anggota
if (isset($_GET['hapus'])) {
  mysqli_query($conn, "DELETE FROM users WHERE id='$_GET[hapus]'");
  header("Location: anggota.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Kelola Anggota</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container" style="width:700px">
  <h2>Kelola Anggota</h2>

  <table border="1" width="100%" cellpadding="10">
    <tr>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>

    <?php
    $users = mysqli_query($conn,"SELECT * FROM users");
    while ($u = mysqli_fetch_assoc($users)) {
      echo "
      <tr>
        <td>$u[nama]</td>
        <td>$u[email]</td>
        <td>$u[role]</td>
        <td>
          <a href='anggota.php?hapus=$u[id]' onclick='return confirm(\"Hapus?\")'>Hapus</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
