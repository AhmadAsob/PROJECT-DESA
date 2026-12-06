<?php
session_start();
include "config.php";

$login_error_admin = "";
$login_error_pegawai = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // ====== LOGIN ADMIN & SUPERADMIN ======
  if (isset($_POST['login_admin'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) === 1) {
      $row = mysqli_fetch_assoc($result);

      // Set Session untuk Admin
      $_SESSION['login'] = true;
      $_SESSION['user'] = $username;
      $_SESSION['id_user'] = $row['id'];

      // SIMPAN ROLE (Admin/Superadmin) KE SESSION
      // Pastikan di tabel 'users' sudah ada kolom 'role'
      $_SESSION['role'] = $row['role'];

      header("Location: dashboard_admin.php");
      exit;
    } else {
      $login_error_admin = "Username atau password salah!";
    }
  }

  // ====== LOGIN PEGAWAI ======
  if (isset($_POST['login_pegawai'])) {
    $nip = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM pegawai WHERE nip='$nip' AND password='$password'";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) === 1) {
      $data = mysqli_fetch_assoc($result);

      // Set Session untuk Pegawai
      $_SESSION['login_pegawai'] = true;
      $_SESSION['nama'] = $data['nama'];
      $_SESSION['nip'] = $data['nip']; //
      $_SESSION['user'] = $nip;

      header("Location: dashboard_pegawai.php");
      exit;
    } else {
      $login_error_pegawai = "NIP atau password salah!";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Login Sistem Desa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    <?php include "style_login.css"; ?>
  </style>
</head>

<body>
  <a href="dashboard.php" class="btn-kembali-dashboard" title="Kembali ke Dashboard">
    <i class="fas fa-arrow-left"></i>
  </a>
  <h2>Portal Sistem Desa</h2>

  <div class="container" id="container">
    <!-- Login Admin Form -->
    <div class="form-container sign-in-container">
      <form method="post">
        <h1>Login Admin</h1>
        <?php if ($login_error_admin) echo "<span style='color:red;'>$login_error_admin</span>"; ?>
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="hidden" name="login_admin" value="1" />
        <button>Masuk</button>
      </form>
    </div>

    <!-- Login Pegawai Form -->
    <div class="form-container sign-up-container">
      <form method="post">
        <h1>Login Pegawai</h1>
        <?php if ($login_error_pegawai) echo "<span style='color:red;'>$login_error_pegawai</span>"; ?>
        <input type="text" name="nip" placeholder="NIP Pegawai" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="hidden" name="login_pegawai" value="1" />
        <button>Masuk</button>
      </form>
    </div>

    <!-- Overlay Animasi -->
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h1>Login Sebagai Admin</h1>
          <p>Masuk untuk mengatur website desa</p>
          <button class="ghost" id="signIn">Admin</button>
        </div>
        <div class="overlay-panel overlay-right">
          <h1>Login Pegawai</h1>
          <p>Masuk sebagai pegawai desa</p>
          <button class="ghost" id="signUp">Pegawai</button>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; <?= date('Y'); ?> Desa Kedung Pomahan Wetan</p>
  </footer>

  <script>
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const container = document.getElementById('container');

    signUpButton.addEventListener('click', () => {
      container.classList.add("right-panel-active");
    });

    signInButton.addEventListener('click', () => {
      container.classList.remove("right-panel-active");
    });
  </script>
</body>

</html>