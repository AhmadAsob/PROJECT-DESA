<?php
session_start();
include 'config.php';

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'superadmin') {
    header("Location: login.php");
    exit;
}

// --- PROSES LOGIKA (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Update Pengaturan Umum
    if (isset($_POST['update_data'])) {
        foreach ($_POST['p'] as $key => $value) {
            $key = mysqli_real_escape_string($koneksi, $key);
            $value = mysqli_real_escape_string($koneksi, $value);
            
            // Menggunakan REPLACE agar jika key belum ada otomatis terbuat (INSERT)
            mysqli_query($koneksi, "REPLACE INTO pengaturan (p_key, p_value) VALUES ('$key', '$value')");
        }

        if (!empty($_FILES['new_foto']['name'])) {
            $uploadDir = "images/";
            $fileName = time() . "_" . basename($_FILES["new_foto"]["name"]);
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES["new_foto"]["tmp_name"], $targetPath)) {
                mysqli_query($koneksi, "UPDATE pengaturan SET p_value='$targetPath' WHERE p_key='foto_kades'");
            }
        }
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data umum diperbarui.'];
    }

    // 2. CRUD Perangkat Desa
    if (isset($_POST['tambah_perangkat'])) {
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
        $tugas = mysqli_real_escape_string($koneksi, $_POST['tugas']);
        $file = "default.jpg";
        if (!empty($_FILES['foto']['name'])) {
            $file = time() . "_" . $_FILES['foto']['name'];
            move_uploaded_file($_FILES['foto']['tmp_name'], "images/" . $file);
        }
        $foto_path = "images/" . $file;
        mysqli_query($koneksi, "INSERT INTO perangkat_desa (nama, jabatan, tugas_fungsi, foto) VALUES ('$nama', '$jabatan', '$tugas', '$foto_path')");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Perangkat baru ditambahkan.'];
    }

    if (isset($_POST['update_perangkat'])) {
        $id = $_POST['id_perangkat'];
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama_perangkat']);
        $tugas = mysqli_real_escape_string($koneksi, $_POST['tugas_perangkat']);
        if (!empty($_FILES['foto_perangkat']['name'])) {
            $file = time() . "_" . $_FILES['foto_perangkat']['name'];
            move_uploaded_file($_FILES['foto_perangkat']['tmp_name'], "images/" . $file);
            mysqli_query($koneksi, "UPDATE perangkat_desa SET foto='images/$file' WHERE id='$id'");
        }
        mysqli_query($koneksi, "UPDATE perangkat_desa SET nama='$nama', tugas_fungsi='$tugas' WHERE id='$id'");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data perangkat diperbarui.'];
    }

    if (isset($_POST['delete_perangkat'])) {
        $id = $_POST['id_perangkat'];
        mysqli_query($koneksi, "DELETE FROM perangkat_desa WHERE id='$id'");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Terhapus!', 'text' => 'Perangkat telah dihapus.'];
    }

    // 3. CRUD Infrastruktur (Tetap Utuh)
    if (isset($_POST['tambah_infra'])) {
        $title = mysqli_real_escape_string($koneksi, $_POST['title']);
        $icon = mysqli_real_escape_string($koneksi, $_POST['icon']);
        $short = mysqli_real_escape_string($koneksi, $_POST['short_desc']);
        $full = mysqli_real_escape_string($koneksi, $_POST['full_desc']);
        $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_data']);
        $slug = strtolower(str_replace(' ', '-', $title));
        $sql = "INSERT INTO infrastruktur (icon, title, short_desc, full_desc, jumlah_data, slug, images) VALUES ('$icon', '$title', '$short', '$full', '$jumlah', '$slug', '')";
        mysqli_query($koneksi, $sql);
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Infrastruktur ditambahkan.'];
    }

    if (isset($_POST['update_infra'])) {
        $id = $_POST['id_infra'];
        $title = mysqli_real_escape_string($koneksi, $_POST['title']);
        $full = mysqli_real_escape_string($koneksi, $_POST['full_desc']);
        $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_data']);
        if (!empty($_FILES['infra_img']['name'])) {
            $file = time() . "_" . $_FILES['infra_img']['name'];
            if (move_uploaded_file($_FILES['infra_img']['tmp_name'], "images/" . $file)) {
                $res_img = mysqli_query($koneksi, "SELECT images FROM infrastruktur WHERE id='$id'");
                $row_img = mysqli_fetch_assoc($res_img);
                $old_images = $row_img['images'];
                $new_path = "images/" . $file;
                $final_images = $old_images ? $old_images . "," . $new_path : $new_path;
                mysqli_query($koneksi, "UPDATE infrastruktur SET images='$final_images' WHERE id='$id'");
            }
        }
        mysqli_query($koneksi, "UPDATE infrastruktur SET title='$title', full_desc='$full', jumlah_data='$jumlah' WHERE id='$id'");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data diperbarui.'];
    }

    if (isset($_POST['hapus_foto_infra'])) {
        $id = $_POST['id_infra'];
        $path_hapus = $_POST['path_gambar'];
        $res = mysqli_query($koneksi, "SELECT images FROM infrastruktur WHERE id='$id'");
        $row = mysqli_fetch_assoc($res);
        $img_array = explode(',', $row['images']);
        $new_array = array_filter($img_array, function ($val) use ($path_hapus) {
            return trim($val) !== trim($path_hapus);
        });
        if (file_exists($path_hapus)) {
            unlink($path_hapus);
        }
        $final_str = implode(',', $new_array);
        mysqli_query($koneksi, "UPDATE infrastruktur SET images='$final_str' WHERE id='$id'");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Dihapus!', 'text' => 'Foto berhasil dihapus.'];
    }

    if (isset($_POST['delete_infra'])) {
        $id = $_POST['id_infra'];
        mysqli_query($koneksi, "DELETE FROM infrastruktur WHERE id='$id'");
        $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Terhapus!', 'text' => 'Data fasilitas telah dihapus.'];
    }

    header("Location: pengaturan.php");
    exit;
}

// Ambil Data
$res = mysqli_query($koneksi, "SELECT * FROM pengaturan");
$p = [];
while ($row = mysqli_fetch_assoc($res)) {
    $p[$row['p_key']] = $row['p_value'];
}
$perangkat_res = mysqli_query($koneksi, "SELECT * FROM perangkat_desa ORDER BY id ASC");
$infra_res = mysqli_query($koneksi, "SELECT * FROM infrastruktur ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_admin.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --blue: #3b82f6;
        --red: #ef4444;
        --gray: #f1f5f9;
        --text: #1e293b;
    }

    body {
        background: var(--gray);
        font-family: 'Inter', sans-serif;
        color: var(--text);
        margin: 0;
    }

    .topbar {
        background: #fff;
        padding: 15px 30px;
        display: flex;
        justify-content: flex-end;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .tab-menu {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
        overflow-x: auto;
    }

    .tab-btn {
        padding: 12px 25px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        color: #000;
        transition: 0.3s;
        white-space: nowrap;
    }

    .tab-btn.active {
        background: var(--blue);
        color: #fff;
        border-color: var(--blue);
    }

    .card {
        background: #fff;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        display: none;
    }

    .card.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        box-sizing: border-box;
    }

    .btn-update {
        background: var(--blue);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-delete {
        background: var(--red);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .preview-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .img-manage-wrapper {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .img-item {
        position: relative;
        width: 80px;
        height: 80px;
    }

    .img-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .btn-del-img {
        position: absolute;
        top: -5px;
        right: -5px;
        background: red;
        color: white;
        border: none;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Styling Khusus Profil Kades */
    .card-header-flex {
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 25px;
        padding-bottom: 10px;
    }

    .card-header-flex h3 {
        margin: 0;
        color: var(--blue);
        font-size: 1.2rem;
    }

    .admin-section-wrapper {
        display: flex;
        flex-direction: column;
        /* Mobile first */
        gap: 20px;
    }

    .photo-upload-container {
        text-align: center;
        position: relative;
    }

    .image-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
    }

    .preview-img-kades {
        width: 100%;
        height: 100%;
        border-radius: 20px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .btn-upload-overlay {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: var(--blue);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid #fff;
        transition: 0.3s;
    }

    .btn-upload-overlay:hover {
        transform: scale(1.1);
    }

    .upload-hint {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 10px;
    }

    /* Container Tambah Data */
    .add-perangkat-box {
        background: #f8fafc;
        padding: 20px;
        border: 2px dashed #cbd5e1;
        border-radius: 15px;
        margin-bottom: 35px;
    }

    .perangkat-item-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }

    .perangkat-item-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .perangkat-flex-layout {
        display: flex;
        flex-direction: column;
        /* Mobile */
        gap: 20px;
    }

    /* Penataan Foto */
    .perangkat-photo-side {
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .avatar-edit {
        position: relative;
        width: 100px;
        height: 100px;
    }

    .perangkat-img-preview {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .edit-icon {
        position: absolute;
        bottom: -5px;
        right: -5px;
        background: var(--blue);
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        cursor: pointer;
        border: 2px solid #fff;
    }

    /* Info & Input */
    .perangkat-info-side {
        flex: 1;
    }

    .badge-input {
        background: #f1f5f9 !important;
        font-weight: 700;
        color: var(--blue);
        border: none;
        text-align: center;
    }

    /* Tombol Aksi */
    .perangkat-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-save-mini,
    .btn-delete-mini {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .btn-save-mini {
        background: #dcfce7;
        color: #166534;
    }

    .btn-delete-mini {
        background: #fee2e2;
        color: #991b1b;
    }


    /* Responsif Desktop */
    @media (min-width: 768px) {
        .admin-section-wrapper {
            flex-direction: row;
            align-items: flex-start;
        }

        .photo-upload-container {
            flex: 1;
        }

        .input-field-group {
            flex: 2;
        }

        .perangkat-flex-layout {
            flex-direction: row;
        }

        .perangkat-photo-side {
            width: 120px;
        }

        .perangkat-img-preview {
            width: 120px;
            height: 120px;
        }

        .avatar-edit {
            width: 120px;
            height: 120px;
        }

        .badge-input {
            text-align: left;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<body>
    <div class="container-form">
        <div class="container">

            <div class="tab-menu">
                <button class="tab-btn active" onclick="openTab('umum')">Profil Kades</button>
                <button class="tab-btn" onclick="openTab('sejarah')">Sejarah Desa</button>
                <button class="tab-btn" onclick="openTab('anggaran')">Anggaran</button>
                <button class="tab-btn" onclick="openTab('kontak')">Kontak & Sosmed</button>
                <button class="tab-btn" onclick="openTab('visimisi')">Visi & Misi</button>
                <button class="tab-btn" onclick="openTab('lokasi')">Lokasi & Batas</button>
                <button class="tab-btn" onclick="openTab('statistik')">Data Penduduk</button>
                <button class="tab-btn" onclick="openTab('perangkat')">Struktur Perangkat</button>
                <button class="tab-btn" onclick="openTab('infra')">Infrastruktur</button>
            </div>

            <div id="umum" class="card active">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="update_data" value="1">

                    <div class="card-header-flex">
                        <h3><i class="fas fa-user-tie"></i> Profil Kepala Desa</h3>
                    </div>

                    <div class="admin-section-wrapper">
                        <div class="photo-upload-container">
                            <div class="image-wrapper">
                                <img src="<?= $p['foto_kades']; ?>" id="preview-kades" class="preview-img-kades">
                                <label for="file-kades" class="btn-upload-overlay">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>
                            <input type="file" id="file-kades" name="new_foto" onchange="handlePreview(this, 'preview-kades')" style="display:none;">
                            <p class="upload-hint">Klik ikon kamera untuk ubah foto</p>
                        </div>

                        <div class="input-field-group">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="p[nama_kades]" value="<?= $p['nama_kades']; ?>" class="form-control" placeholder="Nama Beserta Gelar">
                            </div>
                            <div class="form-group">
                                <label>Jabatan</label>
                                <input type="text" name="p[jabatan_kades]" value="<?= $p['jabatan_kades']; ?>" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 20px;">
                        <label>Kata Sambutan</label>
                        <textarea name="p[sambutan_kades]" rows="6" class="form-control" placeholder="Tulis sambutan hangat untuk warga..."><?= $p['sambutan_kades']; ?></textarea>
                    </div>

                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>

            <div id="sejarah" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">📜 Sejarah Desa</h3>
                    
                    <div class="form-group">
                        <label>Narasi Sejarah (Pembuka)</label>
                        <textarea name="p[sejarah_intro]" rows="6" class="form-control" placeholder="Masukkan narasi sejarah desa..."><?= $p['sejarah_intro'] ?? ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Lini Masa / Timeline (Format: Tahun:Judul:Deskripsi, ...)</label>
                        <textarea name="p[sejarah_timeline]" rows="8" class="form-control" placeholder="Contoh: 1905:Awal Berdiri:Desa terbentuk..., 1945:Kemerdekaan:Warga ikut berjuang..."><?= $p['sejarah_timeline'] ?? ''; ?></textarea>
                        <small style="color: #64748b; display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Gunakan format <strong>Tahun:Judul:Penjelasan</strong>. Pisahkan antar kejadian dengan tanda koma (,).
                        </small>
                    </div>

                    <button type="submit" class="btn-update">Simpan Sejarah</button>
                </form>
            </div>

            <div id="anggaran" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">💰 Transparansi Anggaran</h3>
                    
                    <div class="form-group">
                        <label>Data Anggaran (Format: Nama Bidang:Nilai Juta, ...)</label>
                        <textarea name="p[data_anggaran]" rows="4" class="form-control" placeholder="Contoh: Pendidikan:150, Kesehatan:200, Infrastruktur:500"><?= $p['data_anggaran'] ?? ''; ?></textarea>
                        <small style="color: #64748b; display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Data ini akan muncul dalam bentuk grafik (chart) di Dashboard Utama. Format: <strong>Label:Angka</strong> dipisahkan koma.
                        </small>
                    </div>

                    <button type="submit" class="btn-update">Simpan Data Anggaran</button>
                </form>
            </div>

            <div id="kontak" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">📞 Kontak & Media Sosial</h3>
                    
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Nomor Telepon/HP</label>
                            <input type="text" name="p[telp_desa]" value="<?= $p['telp_desa'] ?? ''; ?>" class="form-control" placeholder="Contoh: 0812-3456-7890">
                        </div>
                        <div class="form-group">
                            <label>Email Desa</label>
                            <input type="email" name="p[email_desa]" value="<?= $p['email_desa'] ?? ''; ?>" class="form-control" placeholder="Contoh: desa@pemerintah.id">
                        </div>
                    </div>

                    <h4 style="margin-top:20px; color:var(--blue);">Link Media Sosial</h4>
                    <div class="grid-2">
                        <div class="form-group">
                            <label><i class="fab fa-facebook"></i> Facebook URL</label>
                            <input type="text" name="p[fb_desa]" value="<?= $p['fb_desa'] ?? ''; ?>" class="form-control" placeholder="https://facebook.com/namadesa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-instagram"></i> Instagram URL</label>
                            <input type="text" name="p[ig_desa]" value="<?= $p['ig_desa'] ?? ''; ?>" class="form-control" placeholder="https://instagram.com/namadesa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-youtube"></i> YouTube URL</label>
                            <input type="text" name="p[yt_desa]" value="<?= $p['yt_desa'] ?? ''; ?>" class="form-control" placeholder="https://youtube.com/c/namadesa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> Nomor WhatsApp</label>
                            <input type="text" name="p[wa_desa]" value="<?= $p['wa_desa'] ?? ''; ?>" class="form-control" placeholder="Contoh: 6281234567890">
                            <small>Gunakan format angka saja (diawali 62)</small>
                        </div>
                    </div>

                    <button type="submit" class="btn-update">Simpan Kontak</button>
                </form>
            </div>

            <div id="visimisi" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">🪧 Visi & Misi</h3>

                    <div class="form-group">
                        <label>Visi Desa</label>
                        <textarea name="p[visi_desa]" rows="4" class="form-control"
                            placeholder="Masukkan visi desa di sini..."><?= $p['visi_desa'] ?? ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Misi Desa (Pisahkan setiap poin dengan tanda koma ",")</label>
                        <textarea name="p[misi_desa]" rows="8" class="form-control"
                            placeholder="Contoh: Misi pertama, Misi kedua, Misi ketiga"><?= $p['misi_desa'] ?? ''; ?></textarea>
                        <small style="color: #64748b; display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Setiap kalimat yang dipisahkan tanda koma (,) akan otomatis menjadi poin-poin daftar di halaman depan.
                        </small>
                    </div>

                    <button type="submit" class="btn-update">Simpan Visi & Misi</button>
                </form>
            </div>

            <!-- <div id="lokasi" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">📍 Identitas & Batas Wilayah</h3>
                    <div class="grid-2">
                        <div class="form-group"><label>Nama Desa</label><input type="text" name="p[nama_desa]" value="<?= $p['nama_desa'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Kecamatan</label><input type="text" name="p[kecamatan]" value="<?= $p['kecamatan'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Kabupaten/Kota</label><input type="text" name="p[kabupaten]" value="<?= $p['kabupaten'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Provinsi</label><input type="text" name="p[provinsi]" value="<?= $p['provinsi'] ?? ''; ?>" class="form-control"></div>
                    </div>
                    <div class="form-group"><label>Alamat Kantor Desa</label><input type="text" name="p[alamat_desa]" value="<?= $p['alamat_desa'] ?? ''; ?>" class="form-control"></div>

                    <h4 style="margin-top:20px; color:var(--blue);">Batas Wilayah</h4>
                    <div class="grid-2">
                        <div class="form-group"><label>Batas Utara</label><input type="text" name="p[batas_utara]" value="<?= $p['batas_utara'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Timur</label><input type="text" name="p[batas_timur]" value="<?= $p['batas_timur'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Selatan</label><input type="text" name="p[batas_selatan]" value="<?= $p['batas_selatan'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Barat</label><input type="text" name="p[batas_barat]" value="<?= $p['batas_barat'] ?? ''; ?>" class="form-control"></div>
                    </div>
                    <button type="submit" class="btn-update">Simpan Data Wilayah</button>
                </form>
            </div> -->

            <div id="lokasi" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">📍 Identitas & Lokasi Maps</h3>

                    <div class="grid-2">
                        <div class="form-group"><label>Nama Desa</label><input type="text" name="p[nama_desa]" value="<?= $p['nama_desa'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Kecamatan</label><input type="text" name="p[kecamatan]" value="<?= $p['kecamatan'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Kabupaten/Kota</label><input type="text" name="p[kabupaten]" value="<?= $p['kabupaten'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Provinsi</label><input type="text" name="p[provinsi]" value="<?= $p['provinsi'] ?? ''; ?>" class="form-control"></div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap Kantor Desa</label>
                        <textarea name="p[alamat_desa]" class="form-control" rows="2"><?= $p['alamat_desa'] ?? ''; ?></textarea>
                    </div>

                    <h4 style="margin-top:20px; color:var(--blue);">Koordinat Google Maps</h4>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Latitude (Garis Lintang)</label>
                            <input type="text" name="p[maps_lat]" value="<?= $p['maps_lat'] ?? ''; ?>" class="form-control" placeholder="Contoh: -7.123456">
                        </div>
                        <div class="form-group">
                            <label>Longitude (Garis Bujur)</label>
                            <input type="text" name="p[maps_lng]" value="<?= $p['maps_lng'] ?? ''; ?>" class="form-control" placeholder="Contoh: 110.123456">
                        </div>
                    </div>

                    <h4 style="margin-top:20px; color:var(--blue);">Batas Wilayah</h4>
                    <div class="grid-2">
                        <div class="form-group"><label>Batas Utara</label><input type="text" name="p[batas_utara]" value="<?= $p['batas_utara'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Timur</label><input type="text" name="p[batas_timur]" value="<?= $p['batas_timur'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Selatan</label><input type="text" name="p[batas_selatan]" value="<?= $p['batas_selatan'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Batas Barat</label><input type="text" name="p[batas_barat]" value="<?= $p['batas_barat'] ?? ''; ?>" class="form-control"></div>
                    </div>

                    <button type="submit" class="btn-update">Simpan Data Wilayah & Lokasi</button>
                </form>
            </div>

            <div id="statistik" class="card">
                <form method="post">
                    <input type="hidden" name="update_data" value="1">
                    <h3 style="margin-top:0; margin-bottom:25px; color:var(--blue); border-bottom: 2px solid var(--blue); padding-bottom:10px;">📊 Data Statistik Penduduk</h3>
                    <div class="grid-2">
                        <div class="form-group"><label>Total Penduduk</label><input type="text" name="p[jml_penduduk]" value="<?= $p['jml_penduduk'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Jumlah Kepala Keluarga (KK)</label><input type="text" name="p[jml_kk]" value="<?= $p['jml_kk'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Jumlah Laki-laki</label><input type="text" name="p[pria]" value="<?= $p['pria'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Jumlah Perempuan</label><input type="text" name="p[wanita]" value="<?= $p['wanita'] ?? ''; ?>" class="form-control"></div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group"><label>Usia Produktif</label><input type="text" name="p[usia_produktif]" value="<?= $p['usia_produktif'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Usia Anak-Anak</label><input type="text" name="p[usia_anak]" value="<?= $p['usia_anak'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Usia Lansia</label><input type="text" name="p[usia_lansia]" value="<?= $p['usia_lansia'] ?? ''; ?>" class="form-control"></div>
                        <div class="form-group"><label>Luas Wilayah (km²)</label><input type="text" name="p[luas_wilayah]" value="<?= $p['luas_wilayah'] ?? ''; ?>" class="form-control"></div>
                    </div>
                    <div class="form-group">
                        <label>Mata Pencaharian (Format: Tani:60,Dagang:20,Lain:20)</label>
                        <input type="text" name="p[data_pekerjaan]" value="<?= $p['data_pekerjaan'] ?? ''; ?>" class="form-control">
                    </div>
                    <button type="submit" class="btn-update">Simpan Data Statistik</button>
                </form>
            </div>

            <div id="perangkat" class="card">
                <div class="add-perangkat-box">
                    <h3><i class="fas fa-plus-circle"></i> Tambah Perangkat Baru</h3>
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="tambah_perangkat" value="1">
                        <div class="grid-2">
                            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso"></div>
                            <div class="form-group"><label>Jabatan</label><input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Sekretaris Desa"></div>
                        </div>
                        <div class="form-group"><label>Tugas & Fungsi</label><textarea name="tugas" class="form-control" rows="2" placeholder="Jelaskan tupoksi singkat..."></textarea></div>
                        <div class="form-group"><label>Foto Profil</label><input type="file" name="foto" class="form-control"></div>
                        <button type="submit" class="btn-update shadow-blue">Tambahkan Perangkat</button>
                    </form>
                </div>

                <h3 style="margin-bottom: 20px;"><i class="fas fa-users"></i> Daftar Perangkat Desa</h3>

                <div class="perangkat-list">
                    <?php while ($pd = mysqli_fetch_assoc($perangkat_res)): ?>
                        <div class="perangkat-item-card">
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="update_perangkat" value="1">
                                <input type="hidden" name="id_perangkat" value="<?= $pd['id']; ?>">

                                <div class="perangkat-flex-layout">
                                    <div class="perangkat-photo-side">
                                        <div class="avatar-edit">
                                            <img src="<?= $pd['foto']; ?>" id="preview-<?= $pd['id']; ?>" class="perangkat-img-preview">
                                            <label for="file-<?= $pd['id']; ?>" class="edit-icon"><i class="fas fa-pen"></i></label>
                                            <input type="file" id="file-<?= $pd['id']; ?>" name="foto_perangkat" onchange="handlePreview(this, 'preview-<?= $pd['id']; ?>')" style="display:none;">
                                        </div>
                                    </div>

                                    <div class="perangkat-info-side">
                                        <div class="form-group">
                                            <label>Jabatan</label>
                                            <input type="text" name="jabatan_readonly" value="<?= $pd['jabatan']; ?>" class="form-control badge-input" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Nama</label>
                                            <input type="text" name="nama_perangkat" value="<?= $pd['nama']; ?>" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Tugas & Fungsi</label>
                                            <textarea name="tugas_perangkat" rows="2" class="form-control"><?= $pd['tugas_fungsi']; ?></textarea>
                                        </div>

                                        <div class="perangkat-actions">
                                            <button type="submit" class="btn-save-mini"><i class="fas fa-check"></i> Simpan</button>
                                            <button type="button" class="btn-delete-mini" onclick="confirmDelete('perangkat', <?= $pd['id']; ?>)"><i class="fas fa-trash"></i> Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <div id="infra" class="card">
                <div style="background: #f8fafc; padding: 25px; border: 2px dashed var(--blue); border-radius: 15px; margin-bottom: 40px;">
                    <h3 style="margin-top:0; margin-bottom:25px;">➕ Tambah Fasilitas Baru</h3>
                    <form method="post">
                        <input type="hidden" name="tambah_infra" value="1">
                        <div class="grid-2">
                            <div class="form-group"><label>Nama Fasilitas</label><input type="text" name="title" placeholder="Contoh: Balai Desa" class="form-control" required></div>
                            <div class="form-group"><label>Icon (FontAwesome)</label><input type="text" name="icon" placeholder="fas fa-home" class="form-control" required></div>
                        </div>
                        <div class="form-group"><label>Statistik (Label:Nilai, ...)</label><input type="text" name="jumlah_data" placeholder="Contoh: Kapasitas:200, Luas:50m" class="form-control"></div>
                        <div class="form-group"><label>Deskripsi Lengkap</label><textarea name="full_desc" rows="3" class="form-control"></textarea></div>
                        <button type="submit" class="btn-update">Tambahkan Fasilitas</button>
                    </form>
                </div>

                <h3 style="border-bottom: 2px solid #eee; margin-bottom:25px; padding-bottom:10px;">📋 Daftar Infrastruktur</h3>
                <?php while ($infra = mysqli_fetch_assoc($infra_res)): ?>
                    <div style="padding: 25px; border: 1px solid #eee; border-radius: 20px; margin-bottom: 30px;">
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="update_infra" value="1">
                            <input type="hidden" name="id_infra" value="<?= $infra['id']; ?>">

                            <h4 style="margin-top:0; color:var(--blue); border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;"><?= $infra['title']; ?></h4>

                            <div class="grid-2">
                                <div class="form-group"><label>Nama</label><input type="text" name="title" value="<?= $infra['title']; ?>" class="form-control"></div>
                                <div class="form-group"><label>Statistik</label><input type="text" name="jumlah_data" value="<?= $infra['jumlah_data']; ?>" class="form-control"></div>
                            </div>
                            <div class="form-group"><label>Deskripsi</label><textarea name="full_desc" rows="3" class="form-control"><?= $infra['full_desc']; ?></textarea></div>

                            <div class="form-group">
                                <label>Galeri Foto (Klik tanda X untuk menghapus)</label>
                                <div class="img-manage-wrapper">
                                    <?php
                                    $imgs = explode(',', $infra['images']);
                                    foreach ($imgs as $img): if ($img):
                                    ?>
                                            <div class="img-item">
                                                <img src="<?= trim($img); ?>">
                                                <button type="button" class="btn-del-img" onclick="deleteInfraPhoto(<?= $infra['id']; ?>, '<?= trim($img); ?>')">&times;</button>
                                            </div>
                                    <?php endif;
                                    endforeach; ?>
                                </div>
                                <div style="margin-top:15px;">
                                    <input type="file" name="infra_img" class="form-control">
                                </div>
                            </div>

                            <div style="display: flex; gap: 10px; margin-top: 20px;">
                                <button type="submit" class="btn-update" style="flex: 1;">
                                    <i class="fas fa-save"></i> Update Data & Foto
                                </button>
                                <button type="button" class="btn-delete" onclick="confirmDelete('infra', <?= $infra['id']; ?>)" style="flex: 1;">
                                    <i class="fas fa-trash"></i> Hapus Fasilitas
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <form id="delete-infra-form" method="post" style="display:none;"><input type="hidden" name="delete_infra" value="1"><input type="hidden" name="id_infra" id="del-infra-id"></form>
    <form id="delete-perangkat-form" method="post" style="display:none;"><input type="hidden" name="delete_perangkat" value="1"><input type="hidden" name="id_perangkat" id="del-perangkat-id"></form>
    <form id="delete-photo-form" method="post" style="display:none;"><input type="hidden" name="hapus_foto_infra" value="1"><input type="hidden" name="id_infra" id="del-photo-infra-id"><input type="hidden" name="path_gambar" id="del-photo-path"></form>

    <script>
        function openTab(tabId) {
            $('.card').removeClass('active');
            $('.tab-btn').removeClass('active');
            $('#' + tabId).addClass('active');
            $(`button[onclick="openTab('${tabId}')"]`).addClass('active');
        }

        function handlePreview(input, targetId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + targetId).attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function confirmDelete(type, id) {
            Swal.fire({
                title: 'Hapus Data?',
                text: "Data akan hilang permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (type === 'infra') {
                        $('#del-infra-id').val(id);
                        $('#delete-infra-form').submit();
                    } else {
                        $('#del-perangkat-id').val(id);
                        $('#delete-perangkat-form').submit();
                    }
                }
            });
        }

        function deleteInfraPhoto(id, path) {
            Swal.fire({
                title: 'Hapus Foto?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#del-photo-infra-id').val(id);
                    $('#del-photo-path').val(path);
                    $('#delete-photo-form').submit();
                }
            });
        }
    </script>
</body>

</html>