<?php
session_start();
include "config.php";

// Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Filter
$tgl_mulai   = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-d');
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');
$keyword     = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';

// Query Utama
$sql = "SELECT presensi.*, pegawai.nama, pegawai.jabatan 
        FROM presensi 
        JOIN pegawai ON presensi.nip = pegawai.nip 
        WHERE (presensi.tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai')";

if (!empty($keyword)) {
    $sql .= " AND (pegawai.nama LIKE '%$keyword%' OR pegawai.nip LIKE '%$keyword%')";
}

$sql .= " ORDER BY presensi.tanggal DESC, presensi.jam_masuk ASC";
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen presensi Pegawai</title>
    <?php include 'head_admin.php'; ?>
    <style>
        .presensi-card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .filter-box {
            background: #f8fafc;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
        }

        .filter-input {
            padding: 10px 15px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            outline: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .filter-input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .btn-filter {
            background: #4361ee;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-export {
            background: #10b981;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .btn-filter:hover, .btn-export:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #4361ee;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 0.85rem;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #edf2f7;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .thumb-presensi {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            cursor: zoom-in;
            transition: 0.3s;
        }

        .thumb-presensi:hover {
            transform: scale(1.1);
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .bg-masuk {
            background: #dcfce7;
            color: #166534;
        }

        .bg-pulang {
            background: #e0f2fe;
            color: #0369a1;
        }

        .action-btns {
            display: flex;
            gap: 5px;
        }

        .btn-act {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
            color: white;
        }

        .btn-info {
            background: #0ea5e9;
        }

        .btn-warning {
            background: #f59e0b;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-act:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            border-radius: 20px;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="main-content">
        <div class="presensi-card">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <h3><i class="fas fa-fingerprint text-primary"></i> Monitoring Presensi</h3>
                <span class="text-primary" style="font-weight: bold;">
                    <?php 
                    if($tgl_mulai == $tgl_selesai) {
                        echo date('d F Y', strtotime($tgl_mulai));
                    } else {
                        echo date('d M', strtotime($tgl_mulai)) . " - " . date('d M Y', strtotime($tgl_selesai));
                    }
                    ?>
                </span>
            </div>

            <form method="GET" class="filter-box">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label>Mulai Tanggal</label>
                        <input type="date" name="tgl_mulai" value="<?= $tgl_mulai; ?>" class="filter-input">
                    </div>
                    <div class="filter-group">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" value="<?= $tgl_selesai; ?>" class="filter-input">
                    </div>
                    <div class="filter-group">
                        <label>Nama / NIP</label>
                        <input type="text" name="keyword" value="<?= $keyword; ?>" placeholder="Cari pegawai..." class="filter-input">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="export_excel_presensi.php?tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>&keyword=<?= $keyword; ?>" class="btn-export">
                            <i class="fas fa-file-excel"></i> Excel
                        </a>
                    </div>
                </div>
            </form>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pegawai</th>
                            <th>Foto</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>GPS & Alamat</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><small><?= date('d/m/y', strtotime($row['tanggal'])); ?></small></td>
                                    <td>
                                        <strong><?= $row['nama']; ?></strong><br>
                                        <small class="text-muted"><?= $row['nip']; ?></small>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 5px;">
                                            <img src="uploads/presensi/<?= $row['foto_masuk'] ?: 'no-image.png'; ?>" class="thumb-presensi" onclick="viewImage(this.src)">
                                            <?php if ($row['foto_pulang']): ?>
                                                <img src="uploads/presensi/<?= $row['foto_pulang']; ?>" class="thumb-presensi" onclick="viewImage(this.src)">
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-success">In: <?= $row['jam_masuk']; ?></small><br>
                                        <small class="text-danger">Out: <?= $row['jam_pulang'] ?: '--:--'; ?></small>
                                    </td>
                                    <td>
                                        <span class="badge-status <?= $row['status'] == 'hadir' ? 'bg-masuk' : 'bg-pulang'; ?>">
                                            <?= $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="https://www.google.com/maps?q=<?= $row['lat_masuk']; ?>,<?= $row['long_masuk']; ?>" target="_blank" style="font-size: 11px; text-decoration:none;">
                                            <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                                        </a><br>
                                        <small style="font-size: 10px; color: #777;"><?= substr($row['alamat'], 0, 30); ?>...</small>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn-act btn-info btn-detail" data-id="<?= $row['id_presensi']; ?>" title="Detail Lengkap"><i class="fas fa-eye"></i></button>
                                            <button class="btn-act btn-warning btn-edit-presensi" data-id="<?= $row['id_presensi']; ?>" title="Edit Data"><i class="fas fa-pen"></i></button>
                                            <button class="btn-act btn-danger btn-delete-presensi" data-id="<?= $row['id_presensi']; ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada data presensi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="presensiModal" class="modal">
        <div class="modal-content">
            <div id="modalHeader" style="padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center;">
                <h4 id="modalTitle" style="margin:0;">Detail presensi</h4>
                <span style="cursor:pointer; font-size: 24px;" onclick="closeModal()">&times;</span>
            </div>
            <div id="modalBody" style="padding: 20px;">
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const modal = $('#presensiModal');

        function closeModal() {
            modal.fadeOut();
        }

        // 1. DETAIL presensi
        $(document).on('click', '.btn-detail', function() {
            const id = $(this).data('id');
            $('#modalTitle').text('Detail presensi Pegawai');
            $('#modalHeader').css('background', '#0ea5e9');
            modal.css('display', 'flex').hide().fadeIn();
            $.post('ambil_detail_presensi.php', {
                id: id
            }, function(data) {
                $('#modalBody').html(data);
            });
        });

        // 2. EDIT presensi
        $(document).on('click', '.btn-edit-presensi', function() {
            const id = $(this).data('id');
            $('#modalTitle').text('Edit Data Presensi');
            $('#modalHeader').css('background', '#f59e0b');
            modal.css('display', 'flex').hide().fadeIn();
            $.post('ambil_presensi.php', {
                id: id
            }, function(data) {
                $('#modalBody').html(data);
            });
        });

        // 3. DELETE presensi
        $(document).on('click', '.btn-delete-presensi', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Hapus data presensi?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'hapus_presensi.php?id=' + id + '&tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>&keyword=<?= $keyword; ?>';
                }
            });
        });

        // Preview Gambar
        function viewImage(src) {
            Swal.fire({
                imageUrl: src,
                imageAlt: 'Foto presensi',
                showConfirmButton: false,
                background: 'transparent'
            });
        }

        $(window).on('click', function(e) {
            if ($(e.target).is('#presensiModal')) closeModal();
        });
    </script>

    <?php if (isset($_SESSION['status_update'])): ?>
        <script>
            Swal.fire({
                icon: '<?= $_SESSION['status_update'] == "success" ? "success" : "error" ?>',
                title: '<?= $_SESSION['status_update'] == "success" ? "Berhasil!" : "Gagal!" ?>',
                timer: 1500,
                showConfirmButton: false
            });
        </script>
    <?php unset($_SESSION['status_update']);
    endif; ?>

</body>

</html>