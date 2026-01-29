<?php
include "../config/database.php";

// CEK LOGIN
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}

// CEK PARAMETER ID BUKU
if (!isset($_GET['id'])) {
  die("Buku tidak ditemukan");
}

$id_buku = $_GET['id'];
$user_id = $_SESSION['id'];

// CEK APAKAH BUKU ADA & STOK > 0
$buku = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id_buku'");
$data = mysqli_fetch_assoc($buku);

if (!$data) {
  die("Buku tidak valid");
}

if ($data['stok'] <= 0) {
  die("Stok buku habis");
}

// SIMPAN PEMINJAMAN
mysqli_query($conn,
  "INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam)
   VALUES ('$user_id', '$id_buku', CURDATE())"
);

// KURANGI STOK
mysqli_query($conn,
  "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'"
);

header("Location: dashboard.php");
exit;
