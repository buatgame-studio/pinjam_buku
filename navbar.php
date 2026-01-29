<nav>
  <a href="/pinjam_buku/index.php">Home</a>

  <?php if (isset($_SESSION['login'])): ?>
    <?php if ($_SESSION['role'] == 'admin'): ?>
      <a href="/pinjam_buku/admin/dashboard.php">Admin</a>
    <?php else: ?>
      <a href="/pinjam_buku/user/dashboard.php">User</a>
    <?php endif; ?>
    <a href="/pinjam_buku/auth/logout.php">Logout</a>
  <?php else: ?>
    <a href="/pinjam_buku/auth/login.php">Login</a>
    <a href="/pinjam_buku/auth/register.php">Register</a>
  <?php endif; ?>
</nav>
