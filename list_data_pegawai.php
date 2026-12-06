<?php
session_start();
include "config.php";

// Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// --- LOGIKA PAGINATION ---
$limit = 5; // Batas maksimal 5 data per halaman
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page > 1) ? ($page * $limit) - $limit : 0;

// Logika Pencarian
$keyword = "";
if (isset($_POST['search'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $page = 1; // Reset ke halaman 1 saat mencari
    $offset = 0;
} elseif (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
}

// Hitung Total Data untuk menentukan jumlah halaman
$query_count = "SELECT COUNT(*) AS total FROM pegawai WHERE nama LIKE '%$keyword%' OR nip LIKE '%$keyword%'";
$res_count = mysqli_query($koneksi, $query_count);
$data_count = mysqli_fetch_assoc($res_count);
$total_data = $data_count['total'];
$total_halaman = ceil($total_data / $limit);

// Query Utama dengan Limit & Offset
$sql = "SELECT pegawai.*, users.username AS nama_admin 
        FROM pegawai 
        LEFT JOIN users ON pegawai.id_admin = users.id 
        WHERE pegawai.nama LIKE '%$keyword%' OR pegawai.nip LIKE '%$keyword%'
        ORDER BY pegawai.id_pegawai DESC 
        LIMIT $offset, $limit";
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Pegawai Desa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php include 'head_admin.php'; ?>
    <style>
        :root {
            --primary: #4361ee;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #0ea5e9;
        }

        .main-content {
            padding: 30px;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            /* Full Width */
        }

        .container-list {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            width: 100%;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        /* Modern Pagination */
        .pagination-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
            gap: 5px;
        }

        .page-item {
            padding: 8px 14px;
            background: #fff;
            border: 1px solid #e2e8f0;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .page-item:hover {
            background: #f1f5f9;
            color: var(--primary);
        }

        .page-item.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .page-item.disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        /* Search Bar */
        .search-form {
            display: flex;
            background: #f1f5f9;
            padding: 5px 5px 5px 20px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
        }

        .search-form input {
            border: none;
            background: transparent;
            outline: none;
            width: 250px;
            font-weight: 500;
        }

        .btn-search {
            background: var(--primary);
            color: white;
            border: none;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            cursor: pointer;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table thead tr {
            background: #f8fafc;
            text-align: left;
        }

        table th {
            padding: 15px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .img-pegawai {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .btn-act {
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            cursor: pointer;
            border: none;
            transition: 0.2s;
            text-decoration: none;
        }

        .btn-edit {
            background: #fef3c7;
            color: #d97706;
        }

        .btn-delete {
            background: #fee2e2;
            color: #ef4444;
        }

        .btn-info-detail {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .btn-act:hover {
            transform: translateY(-2px);
        }

        .zoom-img {
            transition: transform 0.3s ease, border-color 0.3s ease;
            border: 2px solid transparent;
        }

        .zoom-img:hover {
            transform: scale(1.1);
            border-color: var(--primary);
        }

        /* Modal Styles */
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
            max-width: 700px;
            border-radius: 24px;
            overflow: hidden;
            animation: slideUp 0.4s ease;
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

        .modal-header {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .modal-body {
            padding: 25px;
            max-height: 70vh;
            overflow-y: auto;
        }

        /* --- PERBAIKAN RESPONSIVE --- */

        @media (max-width: 768px) {
            .main-content {
                padding: 10px;
                /* Kurangi padding luar di mobile */
            }

            .container-list {
                padding: 15px;
                border-radius: 15px;
            }

            .header-flex {
                flex-direction: column;
                /* Judul dan Search menumpuk vertikal */
                align-items: stretch;
                gap: 15px;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
                /* Search bar memenuhi layar */
            }

            /* Transformasi Tabel Menjadi Card */
            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
                width: 100%;
            }

            table thead {
                display: none;
                /* Sembunyikan header asli */
            }

            table tr {
                margin-bottom: 20px;
                border: 1px solid #e2e8f0;
                border-radius: 15px;
                padding: 10px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
            }

            table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                padding: 10px 5px;
                border-bottom: 1px dotted #f1f5f9;
            }

            table td:last-child {
                border-bottom: none;
                justify-content: center;
                /* Tombol aksi di tengah */
                background: #f8fafc;
                margin-top: 10px;
                border-radius: 10px;
            }

            /* Tambahkan Label untuk data di mobile */
            table td::before {
                content: attr(data-label);
                font-weight: 700;
                text-align: left;
                color: #64748b;
                font-size: 0.75rem;
                text-transform: uppercase;
            }

            .img-pegawai {
                width: 50px;
                height: 50px;
            }

            .pagination-container {
                justify-content: center;
                /* Pagination di tengah */
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <div class="main-content">
        <div class="container-list">
            <div class="header-flex">
                <h2 style="margin:0;"><i class="fas fa-id-badge text-primary"></i> Personel Desa</h2>
                <form method="POST" class="search-form">
                    <input type="text" name="keyword" placeholder="Cari Nama atau NIP..." value="<?= htmlspecialchars($keyword); ?>">
                    <button type="submit" name="search" class="btn-search"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="pagination-container">
                <a href="?halaman=<?= ($page > 1) ? $page - 1 : 1; ?>&keyword=<?= $keyword; ?>" class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>

                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
                    <a href="?halaman=<?= $i; ?>&keyword=<?= $keyword; ?>" class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                        <?= $i; ?>
                    </a>
                <?php endfor; ?>

                <a href="?halaman=<?= ($page < $total_halaman) ? $page + 1 : $total_halaman; ?>&keyword=<?= $keyword; ?>" class="page-item <?= ($page >= $total_halaman) ? 'disabled' : ''; ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>



            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Profil</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = $offset + 1;
                        while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td data-label="No"><span style="color: #94a3b8; font-size: 0.8rem;"><?= $no++; ?></span></td>
                                <td data-label="Profil">
                                    <img src="uploads/<?= $row['foto'] ?: 'default.png'; ?>"
                                        class="img-pegawai zoom-img"
                                        style="cursor: zoom-in;"
                                        alt="<?= $row['nama']; ?>">
                                </td>
                                <td data-label="NIP"><strong><?= $row['nip']; ?></strong></td>
                                <td data-label="Nama" style="font-weight: 600; color: #334155;"><?= $row['nama']; ?></td>
                                <td data-label="Jabatan"><span style="background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem;"><?= $row['jabatan']; ?></span></td>
                                <td data-label="">
                                    <div class="action-btns">
                                        <button class="btn-act btn-info-detail btn-trigger-detail" data-id="<?= $row['id_pegawai']; ?>" title="Detail"><i class="fas fa-eye"></i></button>
                                        <button class="btn-act btn-edit btn-trigger-edit" data-id="<?= $row['id_pegawai']; ?>" title="Edit"><i class="fas fa-pen"></i></button>
                                        <a href="hapus_pegawai.php?id=<?= $row['id_pegawai']; ?>" class="btn-act btn-delete" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="mainModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalHeaderBg">
                <h3 id="modalTitle" style="margin:0;">Judul Modal</h3>
                <span class="close-btn" style="cursor:pointer; font-size: 20px;">&times;</span>
            </div>
            <div class="modal-body" id="modalBodyContent">
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).on('click', '.zoom-img', function() {
            const imgSrc = $(this).attr('src');
            const nama = $(this).closest('tr').find('td[data-label="Nama"]').text();

            Swal.fire({
                title: nama,
                imageUrl: imgSrc,
                imageAlt: 'Foto Pegawai',
                showConfirmButton: false,
                showCloseButton: true,
                background: 'rgba(255, 255, 255, 0.9)',
                backdrop: `rgba(0,0,0,0.8)`,
                customClass: {
                    image: 'rounded-lg shadow-lg'
                }
            });
        });

        $(document).ready(function() {
            const modal = $('#mainModal');

            // Gunakan $(document).on agar tombol tetap berfungsi di semua halaman pagination
            $(document).on('click', '.btn-trigger-detail', function() {
                const id = $(this).data('id');
                $('#modalTitle').html('<i class="fas fa-user-circle"></i> Detail Pegawai');
                $('#modalHeaderBg').css('background', '#0ea5e9');
                modal.css('display', 'flex').hide().fadeIn();
                $.post('ambil_detail_pegawai.php', {
                    id: id
                }, function(data) {
                    $('#modalBodyContent').html(data);
                });
            });

            $(document).on('click', '.btn-trigger-edit', function() {
                const id = $(this).data('id');
                $('#modalTitle').html('<i class="fas fa-user-edit"></i> Perbarui Data');
                $('#modalHeaderBg').css('background', '#4361ee');
                modal.css('display', 'flex').hide().fadeIn();
                $.post('ambil_pegawai.php', {
                    id: id
                }, function(data) {
                    $('#modalBodyContent').html(data);
                });
            });

            $(document).on('click', '.close-btn', function() {
                modal.fadeOut();
            });

            $(window).on('click', function(e) {
                if ($(e.target).is('#mainModal')) modal.fadeOut();
            });
        });
    </script>

    <?php if (isset($_SESSION['status_update'])): ?>
        <script>
            Swal.fire({
                title: '<?= $_SESSION['status_update'] == "success" ? "Berhasil!" : "Gagal!" ?>',
                text: '<?= $_SESSION['status_update'] == "success" ? "Operasi berhasil dilakukan." : "Terjadi kesalahan sistem." ?>',
                icon: '<?= $_SESSION['status_update'] == "success" ? "success" : "error" ?>',
                timer: 2000,
                showConfirmButton: false,
                borderRadius: '20px'
            });
        </script>
    <?php unset($_SESSION['status_update']);
    endif; ?>

</body>

</html>