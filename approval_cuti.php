<?php
session_start();
include "config.php";

// Proteksi: Cek apakah yang masuk Admin atau Superadmin
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'superadmin')) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['proses_approval'])) {
    $id_cuti = $_POST['id_cuti'];
    $status  = $_POST['status'];
    $catatan = mysqli_real_escape_string($koneksi, $_POST['keterangan_admin']);

    mysqli_query($koneksi, "UPDATE cuti SET status='$status', keterangan_admin='$catatan' WHERE id_cuti='$id_cuti'");
    header("Location: approval_cuti.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT cuti.*, pegawai.nama FROM cuti JOIN pegawai ON cuti.nip = pegawai.nip ORDER BY tgl_pengajuan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<?php include 'head_admin.php'; ?>
<head>
    <style>
        .alasan-slider {
            max-width: 180px;
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 5px;
            display: block;
        }

        .alasan-slider::-webkit-scrollbar {
            height: 4px;
        }
        .alasan-slider::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .alasan-slider::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="main-content">
        <div class="card">
            <h2><i class="fas fa-check-double"></i> Approval Cuti Pegawai</h2>
            <table style="width:100%; margin-top:20px; border-collapse:collapse;">
                <thead style="background:#f8fafc; text-align:left;">
                    <tr>
                        <th style="padding:15px;">Pegawai</th>
                        <th>Detail</th>
                        <th>Status</th>
                        <th>Alasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:15px;">
                                <strong><?= $row['nama'] ?></strong><br>
                                <small style="color: #64748b;">NIP: <?= $row['nip'] ?></small>
                            </td>
                            <td>
                                <small>
                                    Tipe: <strong><?= $row['jenis_cuti'] ?></strong> (<?= getWorkdaysCount($row['tgl_mulai'], $row['tgl_selesai']) ?> Hari Kerja)<br>
                                    <?= $row['tgl_mulai'] ?> s.d <?= $row['tgl_selesai'] ?><br>
                                    <span style="color: #4361ee; font-weight: 700;">Sisa Kuota Cuti: <?= getSisaCuti($row['nip'], $koneksi) ?> Hari</span>
                                </small>
                            </td>
                            <td><strong><?= $row['status'] ?></strong></td>
                            <td>
                                <div class="alasan-slider" title="<?= htmlspecialchars($row['alasan']) ?>">
                                    <strong><?= $row['alasan'] ?></strong>
                                </div>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <button onclick="openModal(<?= $row['id_cuti'] ?>)" style="background:#4361ee; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">Review</button>
                                <?php else: ?><i class="fas fa-check-circle text-success"></i><?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div id="modalReview" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:9999;">
        <div style="background:white; padding:30px; border-radius:15px; width:350px;">
            <form method="POST">
                <input type="hidden" name="id_cuti" id="modal_id">
                <select name="status" style="width:100%; padding:10px; margin-bottom:10px;">
                    <option value="Disetujui">Setujui</option>
                    <option value="Ditolak">Tolak</option>
                </select>
                <textarea name="keterangan_admin" placeholder="Catatan" style="width:100%; padding:10px;"></textarea>
                <button type="submit" name="proses_approval" style="width:100%; margin-top:10px; background:#4361ee; color:white; border:none; padding:10px;">Simpan</button>
                <button type="button" onclick="document.getElementById('modalReview').style.display='none'" style="width:100%; margin-top:5px; border:none; padding:5px;">Batal</button>
            </form>
        </div>
    </div>
    <script>
        function openModal(id) {
            document.getElementById('modal_id').value = id;
            document.getElementById('modalReview').style.display = 'flex';
        }
    </script>
</body>

</html>