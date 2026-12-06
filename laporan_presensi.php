<?php
session_start();
include "config.php";

if (!isset($_SESSION['login_pegawai'])) {
    header("Location: login.php");
    exit;
}

$nip = $_SESSION['nip'];

// Ambil riwayat absen pegawai yang login
$sql = "SELECT * FROM presensi WHERE nip = '$nip' ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $sql);

// Hitung total kehadiran bulan ini untuk ringkasan
$bulan_ini = date('m');
$tahun_ini = date('Y');
$total_hadir = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_presensi FROM presensi WHERE nip = '$nip' AND MONTH(tanggal) = '$bulan_ini' AND YEAR(tanggal) = '$tahun_ini'"));

?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_pegawai.php'; ?>
<style>
    .card-summary {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        border-left: 5px solid #2a9d8f;
    }

    .table-container {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table th {
        background: #f8f9fa;
        color: #444;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #eee;
    }

    table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        color: #555;
        vertical-align: middle;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 4px;
    }

    .badge-in {
        background: #e9f5f2;
        color: #2a9d8f;
    }

    .badge-out {
        background: #fef3f2;
        color: #eb5757;
    }

    .btn-maps {
        color: #0d6efd;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        display: block;
        margin-top: 2px;
    }

    .btn-maps:hover {
        text-decoration: underline;
    }

    .location-box {
        font-size: 11px;
        line-height: 1.4;
    }

    .text-muted {
        color: #999;
    }
</style>

<body>
    <div class="main-content">
        <h2 style="margin-bottom: 20px;"><i class="fas fa-file-invoice"></i> Riwayat Presensi Saya</h2>

        <div class="card-summary">
            <div style="background: #e9f5f2; padding: 15px; border-radius: 50%;">
                <i class="fas fa-calendar-check fa-2x" style="color: #2a9d8f;"></i>
            </div>
            <div>
                <h4 style="margin: 0; color: #666;">Total Kehadiran</h4>
                <p style="margin: 0; font-size: 24px; font-weight: bold; color: #333;"><?= $total_hadir ?> <span style="font-size: 14px; font-weight: normal;">Hari (Bulan Ini)</span></p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Lokasi (Maps)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><strong><?= date('d M Y', strtotime($row['tanggal'])) ?></strong></td>
                                <td><span class="badge badge-in"><i class="fas fa-sign-in-alt"></i> <?= $row['jam_masuk'] ?></span></td>
                                <td>
                                    <?php if ($row['jam_pulang']): ?>
                                        <span class="badge badge-out"><i class="fas fa-sign-out-alt"></i> <?= $row['jam_pulang'] ?></span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #f8f9fa; color: #ccc; font-style: italic;">Belum Pulang</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge" style="background: #f0f0f0; color: #666;">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="location-box">
                                        <?php if (!empty($row['lat_masuk']) && !empty($row['long_masuk'])): ?>
                                            <a href="https://www.google.com/maps?q=<?= $row['lat_masuk'] ?>,<?= $row['long_masuk'] ?>" target="_blank" class="btn-maps">
                                                <i class="fas fa-map-marker-alt" style="color: #2a9d8f;"></i> Masuk: <?= substr($row['lat_masuk'], 0, 8) ?>...
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted"><i class="fas fa-times-circle"></i> Lokasi Masuk (-)</span>
                                        <?php endif; ?>

                                        <?php if (!empty($row['lat_pulang']) && !empty($row['long_pulang'])): ?>
                                            <a href="https://www.google.com/maps?q=<?= $row['lat_pulang'] ?>,<?= $row['long_pulang'] ?>" target="_blank" class="btn-maps" style="margin-top: 5px;">
                                                <i class="fas fa-map-marker-alt" style="color: #eb5757;"></i> Pulang: <?= substr($row['lat_pulang'], 0, 8) ?>...
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="display:block; margin-top: 5px;"><i class="fas fa-times-circle"></i> Lokasi Pulang (-)</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                <i class="fas fa-folder-open fa-3x" style="display: block; margin-bottom: 10px;"></i>
                                Belum ada riwayat presensi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer" style="text-align: center; margin-top: 30px; color: #888;">
            © <?= date('Y'); ?> Desa Kedung Pomahan Wetan
        </div>
    </div>
</body>

</html>