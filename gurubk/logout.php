<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include '../pages/samples/koneksi.php';

$id_petugas = $_SESSION['id_petugas'] ?? null;

if ($id_petugas) {
    $aksi = "Logout dari sistem";
    $waktu = date('Y-m-d H:i:s');
mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_petugas, aktivitas, waktu) VALUES ('$id_petugas', '$aksi', '$waktu')");
}

// Hapus session
unset($_SESSION['nama']);
unset($_SESSION['id_petugas']);
unset($_SESSION['level']);
unset($_SESSION['pengaduan_baru_toast_shown']);
session_destroy();

header('location:../pages/samples/index2.php');
exit;
?>
