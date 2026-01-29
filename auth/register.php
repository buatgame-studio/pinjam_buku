
<?php
include "../config/database.php";

if(isset($_POST['register'])){
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  mysqli_query($conn,
    "INSERT INTO users VALUES('', '$nama', '$email', '$password', 'user')"
  );

  header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container">
  <h2>Register</h2>

  <form method="POST">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Daftar</button>
  </form>

  <small>Sudah punya akun? <a href="login.php">Login</a></small>
</div>

</body>
</html>
