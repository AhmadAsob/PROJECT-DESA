<?php

// 1. Ambil semua pengaturan dari database
$query_p = mysqli_query($koneksi, "SELECT * FROM pengaturan");
$p = [];
while ($row = mysqli_fetch_assoc($query_p)) {
    $p[$row['p_key']] = $row['p_value'];
}
?>

<footer class="site-footer">
  <div class="footer-content">
    <div class="footer-info">
      <h4>Kontak Desa</h4>
      <p><i class="fas fa-map-marker-alt"></i> <?= $p['alamat_desa'] ?? 'Alamat belum diatur'; ?></p>
      <p><i class="fas fa-phone"></i> <?= $p['telp_desa'] ?? '0812-3456-7890'; ?></p>
      <p><i class="fas fa-envelope"></i> <?= $p['email_desa'] ?? 'desa@example.com'; ?></p>
    </div>

    <div class="footer-social">
      <h4>Media Sosial</h4>
      <?php if (!empty($p['fb_desa'])): ?>
        <a href="<?= $p['fb_desa']; ?>" target="_blank"><i class="fab fa-facebook"></i></a>
      <?php endif; ?>
      
      <?php if (!empty($p['ig_desa'])): ?>
        <a href="<?= $p['ig_desa']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
      <?php endif; ?>
      
      <?php if (!empty($p['yt_desa'])): ?>
        <a href="<?= $p['yt_desa']; ?>" target="_blank"><i class="fab fa-youtube"></i></a>
      <?php endif; ?>
      
      <?php if (!empty($p['wa_desa'])): ?>
        <a href="https://wa.me/<?= $p['wa_desa']; ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
      <?php endif; ?>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?= date('Y'); ?> <?= $p['nama_desa'] ?? 'Desa'; ?>. All rights reserved.</p>
  </div>
</footer>