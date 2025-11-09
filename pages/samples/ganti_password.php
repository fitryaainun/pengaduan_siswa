<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login dan session NIS tersedia
if (!isset($_SESSION['nis'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$nis = $_SESSION['nis'];
$password_lama = mysqli_real_escape_string($koneksi, $_POST['password_lama']);
$password_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
$konfirmasi_password = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);

// Ambil password lama dari database
$query = mysqli_query($koneksi, "SELECT password FROM siswa WHERE nis = '$nis'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    if ($data['password'] != $password_lama) {
        $_SESSION['pesan'] = "Password lama salah.";
    } elseif ($password_baru != $konfirmasi_password) {
        $_SESSION['pesan'] = "Konfirmasi password tidak cocok.";
    } else {
        // Update password
        $update = mysqli_query($koneksi, "UPDATE siswa SET password = '$password_baru' WHERE nis = '$nis'");
        if ($update) {
            $_SESSION['pesan'] = "Password berhasil diubah.";
        } else {
            $_SESSION['pesan'] = "Gagal mengubah password.";
        }
    }
} else {
    $_SESSION['pesan'] = "Data siswa tidak ditemukan.";
}
header("Location: siswa.php");
exit;
?>
