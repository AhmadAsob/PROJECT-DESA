<?php
include "config.php";
?>
<?php include 'head.php'; ?>
<body>
<?php include 'navbar.php'; ?>

<main>

<div class="container">
<section class="card" data-aos="fade-down">
<h2 class="section-title">Agenda Kegiatan Desa</h2>

  <?php
  $sql = "SELECT * FROM agenda_kegiatan ORDER BY tanggal ASC";
  $result = $koneksi->query($sql);

  if ($result->num_rows > 0): ?>
    <table class="table-agenda">
      <thead>
        <tr>
          <th>Nama Kegiatan</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Lokasi</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td data-label="Nama Kegiatan"><?= htmlspecialchars($row["nama_kegiatan"]) ?></td>
          <td data-label="Tanggal"><?= date("d M Y", strtotime($row["tanggal"])) ?></td>
          <td data-label="Waktu"><?= date("H:i", strtotime($row["waktu"])) ?></td>
          <td data-label="Lokasi"><?= htmlspecialchars($row["lokasi"]) ?></td>
          <td data-label="Keterangan"><?= nl2br(htmlspecialchars($row["keterangan"])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="agenda-no">Belum ada agenda kegiatan yang dijadwalkan.</div>
  <?php endif; ?>
</section>
</div>
</main>
<a href="login.php" class="floating-login-btn" aria-label="Login Admin" title="Login Admin">Login</a>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php'; ?>

</body>
</html>