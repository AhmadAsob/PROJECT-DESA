<?php
session_start();
include "config.php";

if (isset($_POST['update_presensi'])) {
    $id         = mysqli_real_escape_string($koneksi, $_POST['id_presensi']);
    $jam_masuk  = mysqli_real_escape_string($koneksi, $_POST['jam_masuk']);
    $jam_pulang = mysqli_real_escape_string($koneksi, $_POST['jam_pulang']);
    $status     = mysqli_real_escape_string($koneksi, $_POST['status']);
    $tgl_asal   = $_POST['tgl_asal'];

    $sql = "UPDATE presensi SET 
            jam_masuk = '$jam_masuk', 
            jam_pulang = '$jam_pulang', 
            status = '$status' 
            WHERE id_presensi = '$id'";

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['status_update'] = "success";
    } else {
        $_SESSION['status_update'] = "error";
    }

    // Kembali ke halaman presensi dengan tanggal yang sama
    header("Location: presensi_admin.php?tanggal=" . $tgl_asal);
    exit;
}
