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

// Query
$sql = "SELECT presensi.*, pegawai.nama, pegawai.jabatan 
        FROM presensi 
        JOIN pegawai ON presensi.nip = pegawai.nip 
        WHERE (presensi.tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai')";

if (!empty($keyword)) {
    $sql .= " AND (pegawai.nama LIKE '%$keyword%' OR pegawai.nip LIKE '%$keyword%')";
}

$sql .= " ORDER BY presensi.tanggal DESC, presensi.jam_masuk ASC";
$result = mysqli_query($koneksi, $sql);

// Set Headers for Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Presensi_" . $tgl_mulai . "_sd_" . $tgl_selesai . ".xls");
?>

<h2 style="text-align: center;">LAPORAN PRESENSI PEGAWAI</h2>
<p style="text-align: center;">Periode: <?= date('d F Y', strtotime($tgl_mulai)); ?> s/d <?= date('d F Y', strtotime($tgl_selesai)); ?></p>

<table border="1">
    <thead>
        <tr style="background-color: #4361ee; color: white;">
            <th>No</th>
            <th>Tanggal</th>
            <th>NIP</th>
            <th>Nama Pegawai</th>
            <th>Jabatan</th>
            <th>Jam Masuk</th>
            <th>Jam Pulang</th>
            <th>Status</th>
            <th>Alamat Presensi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1;
        while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['tanggal']; ?></td>
                <td>'<?= $row['nip']; ?></td> <!-- Tambahkan kutip agar NIP tidak dianggap angka ilmiah di excel -->
                <td><?= $row['nama']; ?></td>
                <td><?= $row['jabatan']; ?></td>
                <td><?= $row['jam_masuk']; ?></td>
                <td><?= $row['jam_pulang'] ?: '-'; ?></td>
                <td><?= ucfirst($row['status']); ?></td>
                <td><?= $row['alamat']; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
