<?php
session_start();
include "config.php";

// 1. Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Logika CRUD (Proses Data)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tambah Agenda
    if (isset($_POST['tambah_agenda'])) {
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
        $tgl  = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
        $jam  = mysqli_real_escape_string($koneksi, $_POST['waktu']);
        $loc  = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
        $ket  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

        $query = mysqli_query($koneksi, "INSERT INTO agenda_kegiatan (nama_kegiatan, tanggal, waktu, lokasi, keterangan) VALUES ('$nama', '$tgl', '$jam', '$loc', '$ket')");
        if ($query) $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil Disimpan!', 'text' => 'Agenda baru telah dijadwalkan.'];
    }

    // Update Agenda
    if (isset($_POST['update_agenda'])) {
        $id   = $_POST['id_agenda'];
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
        $tgl  = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
        $jam  = mysqli_real_escape_string($koneksi, $_POST['waktu']);
        $loc  = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
        $ket  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

        $query = mysqli_query($koneksi, "UPDATE agenda_kegiatan SET nama_kegiatan='$nama', tanggal='$tgl', waktu='$jam', lokasi='$loc', keterangan='$ket' WHERE id='$id'");
        if ($query) $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Update Berhasil!', 'text' => 'Data agenda telah diperbarui.'];
    }

    // Hapus Agenda
    if (isset($_POST['delete_agenda'])) {
        $id = $_POST['id_agenda'];
        $query = mysqli_query($koneksi, "DELETE FROM agenda_kegiatan WHERE id='$id'");
        if ($query) $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Terhapus!', 'text' => 'Agenda telah berhasil dihapus.'];
    }

    header("Location: agenda_admin.php");
    exit;
}

// 3. Ambil Data untuk Tampilan
$agenda_res = mysqli_query($koneksi, "SELECT * FROM agenda_kegiatan ORDER BY tanggal ASC");
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_admin.php'; ?>

<style>
    :root {
        --indigo-600: #4f46e5;
        --indigo-50: #eef2ff;
    }

    .main-content {
        padding: 30px;
        background-color: #f8fafc;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        /* Agar Full Width */
    }

    .modern-card {
        background: white;
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        width: 100%;
    }

    .add-agenda-wrapper {
        background: linear-gradient(145deg, #ffffff, #f1f5f9);
        border: 1px solid var(--indigo-50);
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 40px;
    }

    .form-label {
        font-weight: 700;
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 8px;
        display: block;
        text-transform: uppercase;
    }

    .modern-input {
        width: 100%;
        padding: 12px 16px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        transition: 0.3s;
        color: #334155;
    }

    .modern-input:focus {
        border-color: var(--indigo-600);
        outline: none;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .agenda-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));
        gap: 20px;
    }

    .agenda-item {
        background: white;
        border-radius: 18px;
        padding: 25px;
        border: 1px solid #f1f5f9;
        transition: 0.3s;
    }

    .agenda-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
    }

    .btn-save {
        background: var(--indigo-600);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-save:hover {
        background: #4338ca;
    }

    .btn-del {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fee2e2;
        padding: 12px;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-del:hover {
        background: #ef4444;
        color: white;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content">
    <div class="modern-card">
        <h2 style="font-weight: 800; margin-bottom: 25px;"><i class="fas fa-calendar-alt text-primary"></i> Pengelolaan Agenda Desa</h2>

        <div class="add-agenda-wrapper">
            <h4 style="margin-bottom: 20px;"><i class="fas fa-plus-circle"></i> Buat Agenda Baru</h4>
            <form method="post">
                <input type="hidden" name="tambah_agenda" value="1">
                <div class="grid-2">
                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" class="modern-input" required placeholder="Misal: Musyawarah Dusun">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="modern-input" required placeholder="Misal: Balai Desa">
                    </div>
                </div>
                <div class="grid-2">
                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="modern-input" required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Waktu</label>
                        <input type="time" name="waktu" class="modern-input" required>
                    </div>
                </div>
                <div style="margin-bottom: 20px;">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="modern-input" placeholder="Rincian acara..."></textarea>
                </div>
                <button type="submit" class="btn-save"><i class="fas fa-check"></i> Publikasikan Agenda</button>
            </form>
        </div>

        <h4 style="margin-bottom: 20px; font-weight: 700;"><i class="fas fa-list"></i> Agenda Mendatang</h4>
        <div class="agenda-grid">
            <?php while ($ag = mysqli_fetch_assoc($agenda_res)): ?>
                <div class="agenda-item">
                    <form method="post">
                        <input type="hidden" name="update_agenda" value="1">
                        <input type="hidden" name="id_agenda" value="<?= $ag['id']; ?>">

                        <div class="grid-2">
                            <div style="margin-bottom: 15px;">
                                <label class="form-label">Kegiatan</label>
                                <input type="text" name="nama_kegiatan" value="<?= $ag['nama_kegiatan']; ?>" class="modern-input">
                            </div>
                            <div style="margin-bottom: 15px;">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="lokasi" value="<?= $ag['lokasi']; ?>" class="modern-input">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div style="margin-bottom: 15px;">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" value="<?= $ag['tanggal']; ?>" class="modern-input">
                            </div>
                            <div style="margin-bottom: 15px;">
                                <label class="form-label">Waktu</label>
                                <input type="time" name="waktu" value="<?= $ag['waktu']; ?>" class="modern-input">
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" rows="2" class="modern-input"><?= $ag['keterangan']; ?></textarea>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-save" style="flex: 1;"><i class="fas fa-save"></i> Update</button>
                            <button type="button" class="btn-del" onclick="confirmHapus(<?= $ag['id']; ?>)"><i class="fas fa-trash"></i></button>
                        </div>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div style="text-align: center; padding: 30px; color: #94a3b8; font-size: 0.8rem;">
    &copy; 2026 Panel Admin Desa Kedung Pomahan Wetan
</div>

<form id="form-hapus" method="post" style="display:none;">
    <input type="hidden" name="delete_agenda" value="1">
    <input type="hidden" name="id_agenda" id="id-hapus">
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmHapus(id) {
        Swal.fire({
            title: 'Hapus Agenda?',
            text: "Data akan dihapus permanen dari web publik!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            borderRadius: '15px'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('id-hapus').value = id;
                document.getElementById('form-hapus').submit();
            }
        });
    }
</script>

<?php if (isset($_SESSION['swal'])): ?>
    <script>
        Swal.fire({
            icon: '<?= $_SESSION['swal']['icon']; ?>',
            title: '<?= $_SESSION['swal']['title']; ?>',
            text: '<?= $_SESSION['swal']['text']; ?>',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            borderRadius: '15px'
        });
    </script>
<?php unset($_SESSION['swal']);
endif; ?>

</body>

</html>