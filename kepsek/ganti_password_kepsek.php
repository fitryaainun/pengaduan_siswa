<?php
session_start();
include '../pages/samples/koneksi.php'; // sesuaikan path, misal '../koneksi.php'

// Pastikan user guru BK sudah login dan session id_petugas tersedia
if (!isset($_SESSION['id_petugas'])) {
    header("Location: kepsek.php");
    exit;
}

$id_petugas = $_SESSION['id_petugas'];

// Ambil data dari form POST
$password_lama = mysqli_real_escape_string($koneksi, $_POST['password_lama']);
$password_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
$konfirmasi_password = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);

// Ambil password lama dari database
$query = mysqli_query($koneksi, "SELECT password FROM petugas WHERE id_petugas = '$id_petugas'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    if ($data['password'] != $password_lama) {
        $_SESSION['pesan'] = "Password lama salah.";
    } elseif ($password_baru != $konfirmasi_password) {
        $_SESSION['pesan'] = "Konfirmasi password tidak cocok.";
    } else {
        // Update password baru
        $update = mysqli_query($koneksi, "UPDATE petugas SET password = '$password_baru' WHERE id_petugas = '$id_petugas'");
        if ($update) {
            $_SESSION['pesan'] = "Password berhasil diubah.";
        } else {
            $_SESSION['pesan'] = "Gagal mengubah password.";
        }
    }
} else {
    $_SESSION['pesan'] = "Data kepsek tidak ditemukan.";
}

// Redirect kembali ke halaman profil kepsek atau dashboard
header("Location: kepsek.php");
exit;
?>
