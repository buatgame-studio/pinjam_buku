<?php
$conn = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$conn) {
  die("Koneksi database gagal");
}

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
