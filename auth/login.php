<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/database.php";

$error = "";

if (isset($_POST['login'])) {
  $email    = $_POST['email'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $data  = mysqli_fetch_assoc($query);

  if ($data && password_verify($password, $data['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['id']    = $data['id'];
    $_SESSION['role']  = $data['role'];

    if ($data['role'] === 'admin') {
      header("Location: ../admin/dashboard.php");
    } else {
      header("Location: ../user/dashboard.php");
    }
    exit;

  } else {
    $error = "Email atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="/pinjam_buku/assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container">
  <h2>Login</h2>

  <?php if ($error): ?>
    <p style="color:red; text-align:center;">
      <?= htmlspecialchars($error) ?>
    </p>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <small>
    Belum punya akun? <a href="register.php">Register</a>
  </small>
</div>

</body>
</html>
