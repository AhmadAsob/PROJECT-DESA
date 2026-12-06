<?php
include "config.php";
if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $res = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai = '$id'");
    $d = mysqli_fetch_assoc($res);
?>

    <style>
        .edit-form-container { padding: 10px 20px 20px 20px; font-family: 'Inter', sans-serif; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 12px; }
        .form-group label { font-size: 11px; font-weight: 700; color: #4b5563; margin-bottom: 5px; text-transform: uppercase; }
        .form-group input, .form-group select, .form-group textarea { 
            padding: 10px; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: 14px; background-color: #f9fafb; 
        }
        .full-width { grid-column: span 2; }
        .btn-update-full { 
            background: #4361ee; color: white; border: none; padding: 15px; width: 100%; 
            border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-update-full:hover { background: #3730a3; }
    </style>

    <div class="edit-form-container">
        <form action="proses_update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_pegawai" value="<?= $d['id_pegawai']; ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $d['nama']; ?>" required>
                </div>
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" value="<?= $d['nip']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" value="<?= $d['jabatan']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki" <?= ($d['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($d['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= $d['tanggal_lahir']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="telepon" value="<?= $d['telepon']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $d['email']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Status Pegawai</label>
                    <select name="status" required>
                        <option value="Tetap" <?= ($d['status'] == 'Tetap') ? 'selected' : ''; ?>>Tetap</option>
                        <option value="Kontrak" <?= ($d['status'] == 'Kontrak') ? 'selected' : ''; ?>>Kontrak</option>
                        <option value="Magang" <?= ($d['status'] == 'Magang') ? 'selected' : ''; ?>>Magang</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" required><?= $d['alamat']; ?></textarea>
                </div>

                <div class="form-group full-width" style="background: #fffbeb; padding: 12px; border-radius: 8px; border: 1px solid #fef3c7;">
                    <label style="color: #92400e;"><i class="fas fa-lock"></i> Ganti Password (Opsional)</label>
                    <input type="password" name="password_baru" placeholder="Kosongkan jika tidak ingin ganti">
                </div>

                <div class="form-group full-width">
                    <label>Foto Pegawai (Biarkan kosong jika tidak ganti)</label>
                    <input type="file" name="foto">
                </div>
            </div>

            <button type="submit" name="update" class="btn-update-full">
                <i class="fas fa-save"></i> Simpan Seluruh Perubahan
            </button>
        </form>
    </div>
<?php } ?>