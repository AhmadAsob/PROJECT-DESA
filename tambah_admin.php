<?php
session_start();
include "config.php";

// Proteksi: Hanya Superadmin yang biasanya boleh menambah akun admin lain
// Anda bisa menyesuaikan logic ini sesuai kebutuhan
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Proses Simpan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // Menggunakan MD5 sesuai kode awal Anda

    // Cek apakah username sudah ada di tabel users
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Username sudah digunakan!'];
    } else {
        // Insert ke tabel users dengan role yang dipilih (admin/superadmin)
        $insert = mysqli_query($koneksi, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
        
        if ($insert) {
            $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Akun ' . ucfirst($role) . ' berhasil ditambahkan.'];
        } else {
            $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Terjadi kesalahan database.'];
        }
    }
    
    header("Location: tambah_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_admin.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .card-role {
        transition: all 0.3s ease;
        border: 2px solid #eee;
        padding: 15px;
        text-align: center;
        border-radius: 10px;
        background: #f9f9f9;
        cursor: pointer;
    }
    input[type="radio"]:checked + .card-role {
        border-color: #2a9d8f;
        background: #e9f5f2;
        color: #2a9d8f;
    }
</style>

<body>
    <div class="form-card" style="max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 30px;">Tambah Akun Pengelola</h2>

        <form method="post" id="form-akun">
            <label style="font-weight: bold; display: block; margin-bottom: 10px;">Level Akses (Role)</label>
            <div class="role-options" style="display: flex; gap: 15px; margin-bottom: 25px;">
                
                <label style="flex: 1;">
                    <input type="radio" name="role" value="admin" checked style="display: none;">
                    <div class="card-role">
                        <i class="fas fa-user-cog"></i><br>Admin
                    </div>
                </label>

                <label style="flex: 1;">
                    <input type="radio" name="role" value="superadmin" style="display: none;">
                    <div class="card-role">
                        <i class="fas fa-user-shield"></i><br>Superadmin
                    </div>
                </label>
            </div>

            <div id="form-fields">
                <label style="font-weight: bold;">Username</label>
                <input type="text" name="username" required style="width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box;">

                <label style="font-weight: bold;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 15px; background: #2a9d8f; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px;">
                <i class="fas fa-plus-circle"></i> Buat Akun Sekarang
            </button>
        </form>
    </div>

    <div class="footer" style="text-align: center; margin-top: 30px; color: #888;">
        &copy; <?= date('Y'); ?> Desa Kedung Pomahan Wetan
    </div>

    <script>
        $(document).ready(function() {
            <?php if (isset($_SESSION['swal'])): ?>
                Swal.fire({
                    icon: '<?= $_SESSION['swal']['icon']; ?>',
                    title: '<?= $_SESSION['swal']['title']; ?>',
                    text: '<?= $_SESSION['swal']['text']; ?>',
                    timer: 2500,
                    showConfirmButton: false
                });
                <?php unset($_SESSION['swal']); ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>