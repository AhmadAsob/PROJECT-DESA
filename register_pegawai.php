<?php
session_start();
include "config.php";

// Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil ID Admin dari sesi
    $id_admin_input = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;

    if (!$id_admin_input) {
        $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Sesi Tidak Valid', 'text' => 'Silakan logout dan login kembali.'];
    } else {
        $nama          = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $nip           = mysqli_real_escape_string($koneksi, $_POST['nip']);
        $jabatan       = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
        $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $telepon       = mysqli_real_escape_string($koneksi, $_POST['telepon']);
        $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
        $status        = mysqli_real_escape_string($koneksi, $_POST['status']);

        // Logika Password: Wajib diisi dan di-encrypt MD5
        $pass_raw      = $_POST['password'];
        $password_final = md5($pass_raw);

        $foto_name = $_FILES['foto']['name'];
        $tmp_name  = $_FILES['foto']['tmp_name'];
        $nama_file_db = "default.png";

        // Cek NIP duplikat
        $cek_nip = mysqli_query($koneksi, "SELECT nip FROM pegawai WHERE nip='$nip'");
        if (mysqli_num_rows($cek_nip) > 0) {
            $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'NIP sudah terdaftar di sistem!'];
        } else {
            // Proses Upload Foto
            if ($foto_name != "") {
                $ekstensi = pathinfo($foto_name, PATHINFO_EXTENSION);
                $nama_file_baru = "IMG_" . date('YmdHis') . "_" . $nip . "." . $ekstensi;
                if (!is_dir("uploads")) {
                    mkdir("uploads", 0777, true);
                }
                if (move_uploaded_file($tmp_name, "uploads/" . $nama_file_baru)) {
                    $nama_file_db = $nama_file_baru;
                }
            }

            $sql = "INSERT INTO pegawai (nip, nama, jabatan, jenis_kelamin, tanggal_lahir, alamat, telepon, email, status, foto, password, id_admin) 
                    VALUES ('$nip', '$nama', '$jabatan', '$jenis_kelamin', '$tanggal_lahir', '$alamat', '$telepon', '$email', '$status', '$nama_file_db', '$password_final', '$id_admin_input')";

            if (mysqli_query($koneksi, $sql)) {
                $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data pegawai berhasil disimpan!'];
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Database error: ' . mysqli_error($koneksi)];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pegawai</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php include 'head_admin.php'; ?>
    <style>
        :root {
            --primary-color: #009879;
            --bg-color: #f4f7f6;
            --text-color: #333;
        }

        .container-form {
            padding: 30px;
            background: #fff;
            margin: 20px auto;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            max-width: 1000px;
        }

        .header-title {
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .header-title h2 {
            margin: 0;
            color: var(--text-color);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #e1e1e1;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background-color: #fafafa;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(0, 152, 121, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: #888;
        }

        .full-width {
            grid-column: span 2;
        }

        .photo-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 12px;
            border: 1px dashed #ccc;
        }

        #preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 15px 45px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            justify-content: center;
        }

        .btn-submit:hover {
            background-color: #007f68;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 152, 121, 0.3);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>
    <div class="container-form">
        <div class="header-title">
            <h2><i class="fas fa-user-plus"></i> Form Registrasi Pegawai</h2>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" placeholder="Masukkan NIP" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" placeholder="Contoh: Perangkat Desa" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="telepon" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@desa.id" required>
                </div>

                <div class="form-group">
                    <label>Password Akun</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password login" required>
                    <i class="fas fa-eye toggle-password" id="eyeIcon"></i>
                </div>

                <div class="form-group">
                    <label>Status Pegawai</label>
                    <select name="status" required>
                        <option value="" disabled selected>-- Pilih Status --</option>
                        <option value="Tetap">Tetap</option>
                        <option value="Kontrak">Kontrak</option>
                        <option value="Magang">Magang</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Masukkan alamat domisili..." required></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Foto Pegawai</label>
                    <div class="photo-upload-wrapper">
                        <img id="preview" src="https://via.placeholder.com/100" alt="Preview Foto">
                        <div>
                            <input type="file" name="foto" accept="image/*" onchange="previewImage(event)">
                            <p style="margin: 5px 0 0; font-size: 0.8rem; color: #777;">Format: JPG, PNG, JPEG. Maks 2MB.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 30px;">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Data Pegawai
                </button>
            </div>
        </form>
    </div>

    <div class="footer" style="text-align: center; margin-top: 30px; color: #888; padding-bottom: 20px;">
        &copy; <?= date('Y'); ?> Desa Kedung Pomahan Wetan
    </div>

    <script>
        // Preview Foto Real-time
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('preview');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // Toggle Password Visibility
        const eyeIcon = document.getElementById('eyeIcon');
        const passwordInput = document.getElementById('password');

        eyeIcon.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });

        // Tampilkan SweetAlert
        $(document).ready(function() {
            <?php if (isset($_SESSION['swal'])): ?>
                Swal.fire({
                    icon: '<?= $_SESSION['swal']['icon']; ?>',
                    title: '<?= $_SESSION['swal']['title']; ?>',
                    text: '<?= $_SESSION['swal']['text']; ?>',
                    confirmButtonColor: '#009879'
                });
                <?php unset($_SESSION['swal']); ?>
            <?php endif; ?>
        });
    </script>
</body>

</html>