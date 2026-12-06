<?php
session_start();
include 'config.php';

// Ambil semua data dari tabel pengaturan dan masukkan ke array $p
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

<div class="container sejarah-modern">
  <div class="title" data-aos="fade-down">
    <h1>Sejarah Desa Karang Tengah</h1>
    <p>Jejak perjalanan dari masa lalu menuju masa depan yang gemilang.</p>
  </div>

  <!-- Bagian 2 kolom: teks dan gambar -->
  <div class="sejarah-intro" data-aos="fade-up">
    <div class="sejarah-text">
      <?php if (!empty($p['sejarah_intro'])): ?>
        <p><?= nl2br($p['sejarah_intro']); ?></p>
      <?php else: ?>
        <p>Desa Karang Tengah berdiri pada awal abad ke-20 sebagai komunitas agraris yang tumbuh di sekitar aliran sungai kecil. Nama desa ini berasal dari dua batu karang besar yang menjadi simbol batas desa.</p>
        <p>Seiring waktu, desa ini menjadi pusat pertanian dan perdagangan lokal. Peran aktif masyarakat dalam perjuangan kemerdekaan menjadikan desa ini penuh nilai sejarah.</p>
      <?php endif; ?>
    </div>
    <div class="sejarah-image">
      <img src="images/gambar6.jpg" alt="Ilustrasi Sejarah Desa">
    </div>
  </div>

  <!-- Timeline sejarah -->
  <div class="timeline" data-aos="fade-up">
    <?php
    if (!empty($p['sejarah_timeline'])) {
      $timeline_raw = explode(',', $p['sejarah_timeline']);
      foreach ($timeline_raw as $item) {
        $parts = explode(':', $item);
        if (count($parts) >= 3) {
          echo '
          <div class="timeline-item">
            <div class="timeline-year">' . trim($parts[0]) . '</div>
            <div class="timeline-content">
              <h3>' . trim($parts[1]) . '</h3>
              <p>' . trim($parts[2]) . '</p>
            </div>
          </div>';
        }
      }
    } else {
      // Fallback Static Data
      $fallback = [
        ['1905', 'Pembentukan Awal', 'Kelompok petani mulai menetap dan membentuk komunitas pertama di wilayah Karang Tengah.'],
        ['1945', 'Perjuangan Kemerdekaan', 'Warga desa turut serta dalam perjuangan melawan penjajahan Belanda dan Jepang.'],
        ['1980', 'Pembangunan Infrastruktur', 'Mulai dibangun jalan desa, saluran irigasi, dan fasilitas umum seperti sekolah dan balai desa.'],
        ['Sekarang', 'Desa Modern', 'Desa berkembang menjadi komunitas modern dengan akses teknologi dan pelayanan digital.']
      ];
      foreach ($fallback as $f) {
        echo '
        <div class="timeline-item">
          <div class="timeline-year">' . $f[0] . '</div>
          <div class="timeline-content">
            <h3>' . $f[1] . '</h3>
            <p>' . $f[2] . '</p>
          </div>
        </div>';
      }
    }
    ?>
  </div>
</div>

<a href="login.php" class="floating-login-btn" aria-label="Login Admin" title="Login Admin">Login</a>

<!-- Date Time & AOS -->
<script>
  function updateDateTime() {
    const now = new Date();
    const dateString = now.toLocaleDateString('id-ID', {
      weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
    const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('time-widget')?.textContent = `${dateString} | ${timeString}`;
  }
  setInterval(updateDateTime, 1000);
  updateDateTime();
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php'; ?>

</body>
</html>
