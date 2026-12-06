<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dashboard_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

date_default_timezone_set('Asia/Jakarta');

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function getWorkdaysCount($startDate, $endDate) {
    $begin = new DateTime($startDate);
    $end = new DateTime($endDate);
    $end->modify('+1 day'); // inclusive

    $interval = new DateInterval('P1D');
    $daterange = new DatePeriod($begin, $interval, $end);

    $workdays = 0;
    foreach ($daterange as $date) {
        $w = (int)$date->format('N'); // 1 (Mon) - 7 (Sun)
        if ($w < 6) { // Monday to Friday
            $workdays++;
        }
    }
    return $workdays;
}

function getSisaCuti($nip, $koneksi) {
    $cek_kuota = mysqli_query($koneksi, "SELECT tgl_mulai, tgl_selesai FROM cuti WHERE nip = '$nip' AND jenis_cuti != 'Sakit' AND status = 'Disetujui'");
    $hari_diambil = 0;
    if ($cek_kuota) {
        while ($row = mysqli_fetch_assoc($cek_kuota)) {
            $hari_diambil += getWorkdaysCount($row['tgl_mulai'], $row['tgl_selesai']);
        }
    }
    $sisa_cuti = 12 - $hari_diambil;
    return $sisa_cuti < 0 ? 0 : $sisa_cuti;
}