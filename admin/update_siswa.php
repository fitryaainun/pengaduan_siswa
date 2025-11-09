<?php
session_start();

if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan inputan
    $nis      = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas     = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $telp     = mysqli_real_escape_string($koneksi, $_POST['telp']);

    // Validasi panjang nomor HP
    if (!preg_match('/^\d{12,13}$/', $telp)) {
        header("Location: data_siswa.php?pesan=telp-tidak-valid");
        exit;
    }

    // Cek apakah username sudah dipakai oleh siswa lain
    $cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username='$username' AND nis != '$nis'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: data_siswa.php?pesan=username-terpakai");
        exit;
    }

    $query = mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas', username='$username', password='$password', telp='$telp' WHERE nis='$nis'");

    if ($query) {
        header("Location: data_siswa.php?pesan=edit-berhasil");
    } else {
        header("Location: data_siswa.php?pesan=edit-gagal");
    }
    exit;
}
?>
