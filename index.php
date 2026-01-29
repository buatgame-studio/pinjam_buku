<?php
include "config/database.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Perpustakaan</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container" style="width:700px">

  <!-- FORM CARI -->
  <form method="GET">
    <input type="text" name="cari" placeholder="Cari buku..." 
           value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
    <button type="submit">Cari</button>
  </form>

  <hr>

  <h3>Hasil Pencarian</h3>

  <?php
  // Ambil keyword
  $cari = $_GET['cari'] ?? '';

  if ($cari != '') {

    $query = mysqli_query(
      $conn,
      "SELECT * FROM buku 
       WHERE judul LIKE '%$cari%' 
          OR penulis LIKE '%$cari%'"
    );

    if (mysqli_num_rows($query) > 0) {

      echo "<table border='1' width='100%' cellpadding='10'>
              <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
              </tr>";

      while ($b = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>$b[judul]</td>
                <td>$b[penulis]</td>
                <td>$b[stok]</td>
              </tr>";
      }

      echo "</table>";

    } else {
      echo "<p><i>Buku tidak ditemukan.</i></p>";
    }

  } else {
    echo "<p><i>Silakan masukkan kata kunci pencarian.</i></p>";
  }
  ?>

</div>

</body>
</html>
