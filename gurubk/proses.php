<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include '../pages/samples/koneksi.php';

$id_petugas = $_SESSION['id_petugas'] ?? null;
$id = $_GET['id'] ?? null;

if (!$id || !$id_petugas) {
    $_SESSION['alert_verif'] = 'gagal';
    header("Location: pengaduan_masuk.php");
    exit;
}

// Ambil data pengaduan (untuk toast)
$data_query = mysqli_query($koneksi, "
    SELECT p.nis, j.nama_jenis_pengaduan 
    FROM pengaduan p
    JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
    WHERE p.id_pengaduan = '$id'
");
$data = mysqli_fetch_assoc($data_query);
$nis = $data['nis'];
$jenis_pengaduan = $data['nama_jenis_pengaduan'];

// Update status menjadi 'proses'
$query = mysqli_query($koneksi, "UPDATE pengaduan SET status='proses' WHERE id_pengaduan='$id'");

if ($query) {
    $aktivitas = "Memverifikasi pengaduan ID $id";
    catatAktivitas($koneksi, $id_petugas, $aktivitas);

  $tgl_notif = date('Y-m-d H:i:s');
$insert_notif = mysqli_query($koneksi, "
    INSERT INTO notifikasi (id_pengaduan, jenis, tgl_notifikasi) 
    VALUES ('$id', 'verifikasi', '$tgl_notif')
");

    $_SESSION['show_pengaduan_baru_toast'] = true; 

if (!isset($_SESSION['aksi_pengaduan'])) {
    $_SESSION['aksi_pengaduan'] = [
        'verifikasi' => ['ids' => []],
        'ditanggapi' => ['ids' => []],
        'ditolak'    => ['ids' => []]
    ];
}

// Tambahkan ID pengaduan ke kategori 'verifikasi'
$_SESSION['aksi_pengaduan']['verifikasi']['ids'][] = $id;

    $_SESSION['alert_verif'] = 'sukses';
} else {
    $_SESSION['alert_verif'] = 'gagal';
}

header("Location: pengaduan_masuk.php");
exit;
?>
