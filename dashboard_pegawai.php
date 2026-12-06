<?php
session_start();
if (!isset($_SESSION['login_pegawai'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_pegawai.php'; ?>

<div class="main-content">
    <div class="card">
        <h3 style="color: var(--primary); margin-bottom: 15px; font-size: 1.5rem;">
            Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?> 👋
        </h3>
        <p style="color: #64748b; line-height: 1.6;">
            Ini adalah halaman dashboard utama untuk mengelola aktivitas kerja Anda.
            Gunakan menu di samping untuk melakukan presensi atau melihat laporan.
        </p>
    </div>

    <div class="footer" style="text-align: center; margin-top: 30px; color: #888;">
        &copy; <?= date('Y'); ?> Desa Kedung Pomahan Wetan
    </div>
</div>
</div>

</html>