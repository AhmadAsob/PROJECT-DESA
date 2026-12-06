<?php
session_start();
include "config.php";

if (isset($_POST['update'])) {
    $id            = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
    $nama          = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nip           = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $jabatan       = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $telepon       = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $password_baru = $_POST['password_baru'];

    // 1. Update Data Utama
    $sql = "UPDATE pegawai SET 
            nama = '$nama', 
            nip = '$nip', 
            jabatan = '$jabatan', 
            jenis_kelamin = '$jenis_kelamin', 
            tanggal_lahir = '$tanggal_lahir', 
            telepon = '$telepon', 
            email = '$email', 
            status = '$status', 
            alamat = '$alamat' 
            WHERE id_pegawai = '$id'";
    
    $query = mysqli_query($koneksi, $sql);

    // 2. Update Password jika diisi
    if (!empty($password_baru)) {
        $pass_hash = md5($password_baru);
        mysqli_query($koneksi, "UPDATE pegawai SET password = '$pass_hash' WHERE id_pegawai = '$id'");
    }

    // 3. Update Foto jika diupload
    if ($_FILES['foto']['name'] != "") {
        $foto_name = time() . "_" . $_FILES['foto']['name'];
        if (move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto_name)) {
            mysqli_query($koneksi, "UPDATE pegawai SET foto = '$foto_name' WHERE id_pegawai = '$id'");
        }
    }

    $_SESSION['status_update'] = ($query) ? "success" : "error";
    header("Location: list_data_pegawai.php");
    exit;
}