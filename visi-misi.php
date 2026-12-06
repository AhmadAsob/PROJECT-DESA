<?php
session_start();
include 'config.php';

// Ambil data dari tabel pengaturan
$query = mysqli_query($koneksi, "SELECT * FROM pengaturan");
$p = [];
while ($row = mysqli_fetch_assoc($query)) {
  $p[$row['p_key']] = $row['p_value'];
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head.php'; ?>

<body>
  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="title" data-aos="fade-down">
      <h1>Visi & Misi <?= htmlspecialchars($p['nama_desa'] ?? 'Desa'); ?></h1>
    </div>

    <div class="visimisi-section">
      <div class="card-visi" data-aos="fade-up">
        <h2>Visi</h2>
        <p>
          "<?= htmlspecialchars($p['visi_desa'] ?? '-'); ?>"
        </p>
      </div>

      <div class="card-misi" data-aos="fade-up" data-aos-delay="200">
        <h2>Misi</h2>
        <ul>
          <?php
          // Memecah teks misi berdasarkan tanda koma (,) agar menjadi list
          $misi_arr = explode(',', $p['misi_desa'] ?? '');
          foreach ($misi_arr as $misi): if (trim($misi) != ""):
          ?>
              <li><?= htmlspecialchars(trim($misi)); ?></li>
          <?php endif;
          endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

  <a href="login.php" class="floating-login-btn" aria-label="Login Admin" title="Login Admin">Login</a>

  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>

  <?php include 'footer.php'; ?>
</body>

</html>