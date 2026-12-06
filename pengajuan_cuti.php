<?php
session_start();
include "config.php";

if (!isset($_SESSION['login_pegawai'])) {
    header("Location: login.php");
    exit;
}

$nip = $_SESSION['nip'] ?? '';

// Hitung total HARI cuti yang disetujui (selain Sakit, mengecualikan sabtu-minggu)
$sisa_cuti = getSisaCuti($nip, $koneksi);

if (isset($_POST['ajukan'])) {
    $tgl_mulai   = mysqli_real_escape_string($koneksi, $_POST['tgl_mulai']);
    $tgl_selesai = mysqli_real_escape_string($koneksi, $_POST['tgl_selesai']);
    $jenis_cuti  = mysqli_real_escape_string($koneksi, $_POST['jenis_cuti']);
    $alasan      = mysqli_real_escape_string($koneksi, $_POST['alasan']);

    // Validasi rentang tanggal
    if (strtotime($tgl_selesai) < strtotime($tgl_mulai)) {
        $_SESSION['swal_cuti'] = "invalid_date_range";
        header("Location: pengajuan_cuti.php");
        exit;
    }

    // Hitung durasi hari pengajuan cuti baru (mengecualikan sabtu-minggu)
    $durasi_baru = getWorkdaysCount($tgl_mulai, $tgl_selesai);

    // 1. Cek Kuota Cuti (Maks 12 hari disetujui, Cuti Sakit tidak dihitung)
    if ($jenis_cuti !== 'Sakit') {
        if ($durasi_baru > $sisa_cuti) {
            $_SESSION['swal_cuti'] = "limit_reached";
            header("Location: pengajuan_cuti.php");
            exit;
        }
    }

    // 2. Validasi Tanggal
    $hari_ini = date('Y-m-d');
    $lusa = date('Y-m-d', strtotime('+2 days'));
    
    // Cek tanggal lampau untuk SEMUA jenis cuti
    if ($tgl_mulai < $hari_ini) {
        $_SESSION['swal_cuti'] = "past_date";
        header("Location: pengajuan_cuti.php");
        exit;
    }

    // Cek H+2 hanya untuk selain Sakit dan Alasan Penting
    if ($jenis_cuti !== 'Sakit' && $jenis_cuti !== 'Alasan Penting' && $tgl_mulai < $lusa) {
        $_SESSION['swal_cuti'] = "sudden_leave";
        header("Location: pengajuan_cuti.php");
        exit;
    }

    $sql = "INSERT INTO cuti (nip, tgl_mulai, tgl_selesai, jenis_cuti, alasan, status) 
            VALUES ('$nip', '$tgl_mulai', '$tgl_selesai', '$jenis_cuti', '$alasan', 'Pending')";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['swal_cuti'] = "success";
    } else {
        $_SESSION['swal_cuti'] = "error";
    }
    header("Location: pengajuan_cuti.php");
    exit;
}

$riwayat = mysqli_query($koneksi, "SELECT * FROM cuti WHERE nip = '$nip' ORDER BY id_cuti DESC");
?>
<!DOCTYPE html>
<html lang="id">
<?php include 'head_pegawai.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Layout Utama */
    .cuti-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .cuti-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .subtitle {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 5px;
    }

    /* Styling Input */
    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 8px;
        color: var(--text-main);
    }

    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-family: inherit;
        background: #f8fafc;
        transition: 0.3s;
    }

    .form-input:focus {
        border-color: var(--primary);
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px var(--primary-soft);
    }

    .grid-date {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
    }

    /* Styling Tabel & Riwayat */
    .table-responsive {
        overflow-x: auto;
        margin-top: 15px;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background: #f1f5f9;
        padding: 12px;
        text-align: left;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .custom-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .info-cuti {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .badge-jenis {
        font-weight: 700;
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .tgl-range {
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .st-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .st-approve {
        background: #dcfce7;
        color: #166534;
    }

    .st-reject {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center;
        color: var(--text-muted);
        padding: 40px !important;
    }

    @media (min-width: 992px) {
        .cuti-grid {
            grid-template-columns: 380px 1fr;
            align-items: start;
        }
    }

    @media (max-width: 576px) {
        .grid-date {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content">
    <div class="cuti-container">
        <div class="cuti-grid">

            <div class="card card-form">
                <h3><i class="fas fa-paper-plane"></i> Form Pengajuan Cuti</h3>
                <p class="subtitle">Isi data di bawah untuk mengajukan cuti kerja.</p>

                <!-- Menambahkan ID pada form untuk validasi JS -->
                <form method="POST" id="formCuti" class="mt-4">
                    <div class="form-group">
                        <label>Jenis Cuti</label>
                        <select name="jenis_cuti" id="jenis_cuti" class="form-input" required>
                            <option value="" disabled selected>Pilih Jenis Cuti</option>
                            <option value="Tahunan">Tahunan</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Melahirkan">Melahirkan</option>
                            <option value="Alasan Penting">Alasan Penting</option>
                        </select>
                    </div>

                    <div class="grid-date">
                        <div class="form-group">
                            <label>Mulai</label>
                            <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label>Selesai</label>
                            <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alasan</label>
                        <textarea name="alasan" rows="3" class="form-input" placeholder="Jelaskan alasan Anda secara singkat..." required></textarea>
                    </div>

                    <button type="submit" name="ajukan" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Kirim Pengajuan
                    </button>
                </form>
            </div>

            <div class="card card-history">
                <h3><i class="fas fa-history"></i> Riwayat Pengajuan</h3>

                <div class="quota-info mb-3" style="margin-top: 20px; padding: 12px 15px; background: rgba(67, 97, 238, 0.08); border-radius: 10px; border-left: 4px solid #4361ee; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <span style="font-weight: 700; color: var(--text-main); font-size: 0.9rem; display: block;">Sisa Kuota Cuti:</span>
                        <small style="color: var(--text-muted); font-size: 0.72rem;">* Cuti Sakit tidak mengurangi kuota cuti</small>
                    </div>
                    <span class="badge-quota" style="background: #4361ee; color: #fff; padding: 4px 12px; border-radius: 20px; font-weight: 800; font-size: 0.85rem;"><?= $sisa_cuti ?> / 12 Hari</span>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Informasi Cuti</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($riwayat) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                                    <tr>
                                        <td>
                                            <div class="info-cuti">
                                                <span class="badge-jenis"><?= $r['jenis_cuti']; ?></span>
                                                <small class="tgl-range"><i class="far fa-calendar-alt"></i> <?= $r['tgl_mulai']; ?> — <?= $r['tgl_selesai']; ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $status = $r['status'];
                                            $class = ($status == 'Pending') ? 'st-pending' : (($status == 'Disetujui') ? 'st-approve' : 'st-reject');
                                            $icon = ($status == 'Pending') ? 'fa-spinner' : (($status == 'Disetujui') ? 'fa-check' : 'fa-times');
                                            ?>
                                            <span class="status-badge <?= $class; ?>">
                                                <i class="fas <?= $icon; ?>"></i> <?= $status; ?>
                                            </span>
                                        </td>
                                        <td><strong><?= $r['keterangan_admin'] ?></strong></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="empty-state">Belum ada riwayat pengajuan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#formCuti').on('submit', function(e) {
            var jenisCuti = $('#jenis_cuti').val();
            var tglMulaiVal = $('#tgl_mulai').val();
            var tglSelesaiVal = $('#tgl_selesai').val();
            var sisaCuti = <?= $sisa_cuti ?>;
            
            if (tglMulaiVal && tglSelesaiVal) {
                var tglMulai = new Date(tglMulaiVal);
                var tglSelesai = new Date(tglSelesaiVal);
                tglMulai.setHours(0,0,0,0);
                tglSelesai.setHours(0,0,0,0);
                
                if (tglSelesai < tglMulai) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal Tidak Valid!',
                        text: 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }
                
                // Hitung durasi pengajuan baru (dalam hari kerja, mengecualikan sabtu-minggu)
                var current = new Date(tglMulai);
                var durasiBaru = 0;
                while (current <= tglSelesai) {
                    var day = current.getDay();
                    if (day !== 0 && day !== 6) { // Bukan Minggu (0) dan Sabtu (6)
                        durasiBaru++;
                    }
                    current.setDate(current.getDate() + 1);
                }
                
                if (jenisCuti !== 'Sakit' && durasiBaru > sisaCuti) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Kuota Cuti Tidak Cukup!',
                        text: 'Pengajuan Anda (' + durasiBaru + ' hari) melebihi sisa kuota cuti (' + sisaCuti + ' hari) yang disetujui.',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }
                
                var hariIni = new Date();
                hariIni.setHours(0,0,0,0);

                var lusa = new Date();
                lusa.setDate(lusa.getDate() + 2); 
                lusa.setHours(0,0,0,0);
                
                // Cek tanggal lampau (Untuk Semua Jenis Cuti)
                if (tglMulai < hariIni) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal Tidak Valid!',
                        text: 'Anda tidak bisa mengajukan cuti untuk hari yang sudah lewat.',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                } 
                
                // Cek H+2 (Hanya untuk selain Sakit dan Alasan Penting)
                if (jenisCuti !== 'Sakit' && jenisCuti !== 'Alasan Penting' && tglMulai < lusa) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Terlalu Mendadak!',
                        text: 'Selain cuti Sakit/Alasan Penting, pengajuan harus dilakukan minimal H+2 (Lusa).',
                        confirmButtonColor: '#4361ee'
                    });
                }
            }
        });
    });
</script>

<?php if (isset($_SESSION['swal_cuti'])): ?>
    <script>
        var statusCuti = '<?= $_SESSION['swal_cuti'] ?>';
        if (statusCuti === "success") {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pengajuan cuti berhasil dikirim.',
                timer: 2000,
                showConfirmButton: false
            });
        } else if (statusCuti === "past_date") {
            Swal.fire({
                icon: 'error',
                title: 'Tanggal Ditolak!',
                text: 'Maaf, Anda tidak bisa mengajukan cuti untuk tanggal yang sudah lewat.',
                confirmButtonColor: '#4361ee'
            });
        } else if (statusCuti === "sudden_leave") {
            Swal.fire({
                icon: 'warning',
                title: 'Terlalu Mendadak!',
                text: 'Selain cuti Sakit atau Alasan Penting, pengajuan minimal dilakukan lusa (H+2).',
                confirmButtonColor: '#4361ee'
            });
        } else if (statusCuti === "limit_reached") {
            Swal.fire({
                icon: 'error',
                title: 'Kuota Cuti Tidak Cukup!',
                text: 'Sisa kuota cuti Anda tidak mencukupi untuk jumlah hari yang diajukan.',
                confirmButtonColor: '#4361ee'
            });
        } else if (statusCuti === "invalid_date_range") {
            Swal.fire({
                icon: 'error',
                title: 'Tanggal Tidak Valid!',
                text: 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
                confirmButtonColor: '#4361ee'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan sistem.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>
<?php unset($_SESSION['swal_cuti']); endif; ?>
</body>
</html>