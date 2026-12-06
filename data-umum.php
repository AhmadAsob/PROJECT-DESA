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

  <main>

    <section class="card" data-aos="fade-down">
      <h2 class="section-title">Profil Desa</h2>
      <dl>
        <dt>Nama Desa</dt>
        <dd><?= $p['nama_desa'] ?? 'Sukamaju'; ?></dd>
        <dt>Kecamatan</dt>
        <dd><?= $p['kecamatan'] ?? '-'; ?></dd>
        <dt>Kabupaten/Kota</dt>
        <dd><?= $p['kabupaten'] ?? '-'; ?></dd>
        <dt>Provinsi</dt>
        <dd><?= $p['provinsi'] ?? '-'; ?></dd>
        <dt>Luas Wilayah</dt>
        <dd><?= $p['luas_wilayah'] ?? '0'; ?> km²</dd>
        <dt>Jumlah Dusun</dt>
        <dd><?= $p['jml_dusun'] ?? '0'; ?> Dusun</dd>
        <dt>Jumlah RW</dt>
        <dd><?= $p['jml_rw'] ?? '0'; ?> RW</dd>
        <dt>Jumlah RT</dt>
        <dd><?= $p['jml_rt'] ?? '0'; ?> RT</dd>
        <dt>Kode Pos</dt>
        <dd><?= $p['kode_pos'] ?? '-'; ?></dd>
        <dt>Alamat Kantor Desa</dt>
        <dd><?= $p['alamat_desa'] ?? '-'; ?></dd>
      </dl>
    </section>

    <section class="card" data-aos="fade-down">
      <h2 class="section-title">Data Penduduk</h2>
      <dl>
        <dt>Total Penduduk</dt>
        <dd><?= number_format($p['jml_penduduk'] ?? 0, 0, ',', '.'); ?> jiwa</dd>
        <dt>Jumlah Kepala Keluarga</dt>
        <dd><?= $p['jml_kk'] ?? '0'; ?> KK</dd>
        <dt>Jenis Kelamin</dt>
        <dd>
          <svg class="icon" viewBox="0 0 24 24" style="fill: #3b82f6;">
            <circle cx="12" cy="12" r="10" />
          </svg> Laki-laki: <?= $p['pria'] ?? '0'; ?><br />
          <svg class="icon" viewBox="0 0 24 24" style="fill: #ec4899;">
            <circle cx="12" cy="12" r="10" />
          </svg> Perempuan: <?= $p['wanita'] ?? '0'; ?>
        </dd>
        <dt>Usia Produktif (15-64 tahun)</dt>
        <dd><?= $p['usia_produktif'] ?? '0'; ?> jiwa</dd>
        <dt>Usia Anak-anak (0-14 tahun)</dt>
        <dd><?= $p['usia_anak'] ?? '0'; ?> jiwa</dd>
        <dt>Usia Lansia (>64 tahun)</dt>
        <dd><?= $p['usia_lansia'] ?? '0'; ?> jiwa</dd>
      </dl>
    </section>

    <section class="card" data-aos="fade-down">
      <h2 class="section-title">Mata Pencaharian</h2>
      <div class="progress-bar-container">
        <?php
        // Mengambil data dari key 'data_pekerjaan' (Format di DB: Tani:60,Dagang:15,Buruh:25)
        $pekerjaan_str = $p['data_pekerjaan'] ?? "Belum ada data:0";
        $pekerjaan_arr = explode(',', $pekerjaan_str);

        foreach ($pekerjaan_arr as $item) {
          $item_data = explode(':', $item);
          if (count($item_data) == 2):
            $label = trim($item_data[0]);
            $percent = trim($item_data[1]);
        ?>
            <div class="label"><?= $label; ?> <span class="percent"><?= $percent; ?>%</span></div>
            <div class="progress-bar">
              <div class="progress" style="width: <?= $percent; ?>%;"></div>
            </div>
        <?php
          endif;
        }
        ?>
      </div>
    </section>

    <section class="card" data-aos="fade-up">
      <h2 class="section-title">Infrastruktur Desa</h2>
      <dl>
        <dt>Jalan Desa</dt>
        <dd><?= $p['infra_jalan'] ?? '-'; ?></dd>
        <dt>Jaringan Listrik</dt>
        <dd><?= $p['infra_listrik'] ?? '-'; ?></dd>
        <dt>Sarana Air Bersih</dt>
        <dd><?= $p['infra_air'] ?? '-'; ?></dd>
        <dt>Sarana Kesehatan</dt>
        <dd><?= $p['infra_kesehatan'] ?? '-'; ?></dd>
        <dt>Sarana Pendidikan</dt>
        <dd><?= $p['infra_pendidikan'] ?? '-'; ?></dd>
      </dl>
    </section>

    <section class="card" data-aos="fade-up">
      <h2 class="section-title">Batas Wilayah Desa</h2>
      <dl>
        <dt>Utara</dt>
        <dd><?= $p['batas_utara'] ?? '-'; ?></dd>
        <dt>Timur</dt>
        <dd><?= $p['batas_timur'] ?? '-'; ?></dd>
        <dt>Selatan</dt>
        <dd><?= $p['batas_selatan'] ?? '-'; ?></dd>
        <dt>Barat</dt>
        <dd><?= $p['batas_barat'] ?? '-'; ?></dd>
      </dl>
    </section>

    <a href="login.php" class="floating-login-btn">Login</a>

  </main>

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