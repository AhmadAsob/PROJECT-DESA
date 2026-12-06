<?php
include "config.php";
if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $res = mysqli_query($koneksi, "SELECT presensi.*, pegawai.nama FROM presensi JOIN pegawai ON presensi.nip = pegawai.nip WHERE id_presensi = '$id'");
    $d = mysqli_fetch_assoc($res);
?>
    <form action="proses_update_presensi.php" method="POST">
        <input type="hidden" name="id_presensi" value="<?= $d['id_presensi']; ?>">
        <input type="hidden" name="tgl_asal" value="<?= $d['tanggal']; ?>">

        <div class="form-group">
            <label>Pegawai</label>
            <input type="text" value="<?= $d['nama']; ?>" class="form-control" readonly>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
            <div class="form-group">
                <label>Jam Masuk</label>
                <input type="time" name="jam_masuk" value="<?= $d['jam_masuk']; ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Jam Pulang</label>
                <input type="time" name="jam_pulang" value="<?= $d['jam_pulang']; ?>" class="form-control">
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="hadir" <?= ($d['status'] == 'hadir') ? 'selected' : ''; ?>>Hadir (Masuk)</option>
                <option value="pulang" <?= ($d['status'] == 'pulang') ? 'selected' : ''; ?>>Pulang (Selesai)</option>
            </select>
        </div>

        <button type="submit" name="update_presensi" class="btn-update-submit" style="background: var(--warning); margin-top: 20px; width: 100%; padding: 12px; border: none; border-radius: 8px; color: #333; font-weight: bold; cursor: pointer;">
            <i class="fas fa-save"></i> Simpan Perubahan Presensi
        </button>
    </form>
<?php } ?>