<?php
session_start();
include "config.php";
$id = $_GET['id'];
$tgl = $_GET['tanggal'];

$query = mysqli_query($koneksi, "DELETE FROM presensi WHERE id_presensi = '$id'");

if ($query) {
    $_SESSION['status_update'] = "success";
} else {
    $_SESSION['status_update'] = "error";
}
header("Location: presensi_admin.php?tanggal=" . $tgl);
