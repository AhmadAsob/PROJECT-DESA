<?php
include "config.php";
$id = $_POST['id'];
$res = mysqli_query($koneksi, "SELECT presensi.*, pegawai.nama FROM presensi JOIN pegawai ON presensi.nip = pegawai.nip WHERE id_presensi = '$id'");
$d = mysqli_fetch_assoc($res);
?>
<div style="text-align: center;">
    <h4 style="margin-bottom: 20px;"><?= $d['nama']; ?></h4>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
        <div>
            <p style="font-size: 12px; font-weight: bold;">FOTO MASUK</p>
            <img src="uploads/presensi/<?= $d['foto_masuk']; ?>" style="width: 100%; border-radius: 10px;">
        </div>
        <div>
            <p style="font-size: 12px; font-weight: bold;">FOTO PULANG</p>
            <img src="uploads/presensi/<?= $d['foto_pulang'] ?: 'no-image.png'; ?>" style="width: 100%; border-radius: 10px;">
        </div>
    </div>
    <div style="text-align: left; background: #f8fafc; padding: 15px; border-radius: 10px;">
        <p><strong>Alamat:</strong> <?= $d['alamat']; ?></p>
        <p><strong>Koordinat In:</strong> <?= $d['lat_masuk']; ?>, <?= $d['long_masuk']; ?></p>
    </div>
</div>