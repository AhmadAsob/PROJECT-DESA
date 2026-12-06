<?php
session_start();
include "config.php";

// 1. Proteksi Halaman: Cek apakah admin sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 3. Ambil data foto terlebih dahulu agar bisa dihapus dari folder
    $query_foto = mysqli_query($koneksi, "SELECT foto FROM pegawai WHERE id_pegawai = '$id'");
    
    if (mysqli_num_rows($query_foto) > 0) {
        $data = mysqli_fetch_assoc($query_foto);
        $nama_foto = $data['foto'];

        // 4. Eksekusi Hapus Data di Database
        $hapus = mysqli_query($koneksi, "DELETE FROM pegawai WHERE id_pegawai = '$id'");

        if ($hapus) {
            // 5. Hapus file foto dari folder uploads (jika bukan foto default)
            if ($nama_foto != "" && $nama_foto != "default.png") {
                $path = "uploads/" . $nama_foto;
                if (file_exists($path)) {
                    unlink($path); // Menghapus file fisik
                }
            }

            echo "<script>
                    alert('Data pegawai berhasil dihapus!');
                    window.location='list_data_pegawai.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data dari database!');
                    window.location='list_data_pegawai.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Data tidak ditemukan!');
                window.location='list_data_pegawai.php';
              </script>";
    }
} else {
    header("Location: list_data_pegawai.php");
    exit;
}
?>