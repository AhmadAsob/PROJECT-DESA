<?php
include "config.php";
if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $res = mysqli_query($koneksi, "SELECT p.*, u.username as admin_nama FROM pegawai p LEFT JOIN users u ON p.id_admin = u.id WHERE p.id_pegawai = '$id'");
    $d = mysqli_fetch_assoc($res);
?>
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="uploads/<?= $d['foto'] ?: 'default.png'; ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #eee;">
        <h2 style="margin: 10px 0;"><?= $d['nama']; ?></h2>
        <p style="color: #666; font-weight: bold;"><?= $d['jabatan']; ?></p>
    </div>
    <div style="line-height: 2.5; border-top: 1px solid #eee; padding-top: 15px;">
        <div style="display: flex; justify-content: space-between;"><strong>NIP:</strong> <span><?= $d['nip']; ?></span></div>
        <div style="display: flex; justify-content: space-between;"><strong>Jenis Kelamin:</strong> <span><?= $d['jenis_kelamin']; ?></span></div>
        <div style="display: flex; justify-content: space-between;"><strong>Telepon:</strong> <span><?= $d['telepon']; ?></span></div>
        <div style="display: flex; justify-content: space-between;"><strong>Tgl Lahir:</strong> <span><?= date('d-m-Y', strtotime($d['tanggal_lahir'])); ?></span></div>
        <div style="display: flex; justify-content: space-between;"><strong>Email:</strong> <span><?= $d['email']; ?></span></div>
        <div style="display: flex; justify-content: space-between;"><strong>Status:</strong> <span style="color:green; font-weight:bold;"><?= $d['status']; ?></span></div>
        <div style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-radius: 8px;">
            <strong>Alamat:</strong><br><?= $d['alamat']; ?>
        </div>
        <p style="font-size: 11px; color: #aaa; margin-top: 15px;">Data ini diinput oleh admin: <?= $d['admin_nama'] ?: 'System'; ?></p>
    </div>
<?php } ?>