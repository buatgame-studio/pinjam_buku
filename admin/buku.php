<?php
include "../config/database.php";

/* Proteksi admin */
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}
if ($_SESSION['role'] !== 'admin') {
  header("Location: ../user/dashboard.php");
  exit;
}

/* ======================
   PROSES TAMBAH BUKU
====================== */
if (isset($_POST['tambah'])) {
  $judul   = $_POST['judul'];
  $penulis = $_POST['penulis'];
  $stok    = $_POST['stok'];

  mysqli_query($conn,
    "INSERT INTO buku (judul, penulis, stok)
     VALUES ('$judul', '$penulis', '$stok')"
  );

  header("Location: buku.php");
  exit;
}

/* ======================
   PROSES HAPUS BUKU
====================== */
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];

  // Cek apakah buku pernah dipinjam
  $cek = mysqli_query($conn,
    "SELECT COUNT(*) as total 
     FROM peminjaman 
     WHERE buku_id='$id'"
  );
  $row = mysqli_fetch_assoc($cek);

  if ($row['total'] > 0) {
    echo "<script>
      alert('Buku tidak bisa dihapus karena pernah dipinjam!');
      window.location='buku.php';
    </script>";
    exit;
  }

  mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");
  header("Location: buku.php");
  exit;
}


/* ======================
   PROSES UPDATE BUKU
====================== */
if (isset($_POST['update'])) {
  $id      = $_POST['id'];
  $judul   = $_POST['judul'];
  $penulis = $_POST['penulis'];
  $stok    = $_POST['stok'];

  mysqli_query($conn,
    "UPDATE buku 
     SET judul='$judul', penulis='$penulis', stok='$stok'
     WHERE id='$id'"
  );

  header("Location: buku.php");
  exit;
}

/* ======================
   AMBIL DATA UNTUK EDIT
====================== */
$edit = null;
if (isset($_GET['edit'])) {
  $id   = $_GET['edit'];
  $qry  = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
  $edit = mysqli_fetch_assoc($qry);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Buku</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container" style="width:750px">
  <h2>Kelola Buku</h2>

  <!-- FORM TAMBAH / EDIT -->
  <form method="POST">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <input type="text" name="judul" placeholder="Judul Buku"
           value="<?= $edit['judul'] ?? '' ?>" required>

    <input type="text" name="penulis" placeholder="Penulis"
           value="<?= $edit['penulis'] ?? '' ?>" required>

    <input type="number" name="stok" placeholder="Stok"
           value="<?= $edit['stok'] ?? '' ?>" required>

    <?php if ($edit): ?>
      <button type="submit" name="update">Update Buku</button>
      <a href="buku.php" style="display:block;text-align:center;margin-top:8px;">
        Batal Edit
      </a>
    <?php else: ?>
      <button type="submit" name="tambah">Tambah Buku</button>
    <?php endif; ?>
  </form>

  <hr>

  <!-- TABEL DATA BUKU -->
  <table border="1" width="100%" cellpadding="10">
    <tr>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>

    <?php
    $buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
    while ($b = mysqli_fetch_assoc($buku)) {
      echo "
      <tr>
        <td>$b[judul]</td>
        <td>$b[penulis]</td>
        <td>$b[stok]</td>
        <td>
          <a href='buku.php?edit=$b[id]'>✏️ Edit</a> |
          <a href='buku.php?hapus=$b[id]'
             onclick=\"return confirm('Hapus buku ini?')\">
             🗑️ Hapus
          </a>
        </td>
      </tr>";
    }
    ?>
  </table>

</div>

</body>
</html>
