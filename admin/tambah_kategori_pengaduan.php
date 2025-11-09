<?php
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = isset($_POST['nama_jenis_pengaduan']) ? trim($_POST['nama_jenis_pengaduan']) : '';

    if ($nama !== '') {
        $nama = mysqli_real_escape_string($koneksi, $nama);

        // Cek apakah kategori sudah ada
        $cek = mysqli_query($koneksi, "SELECT * FROM jenis_pengaduan WHERE nama_jenis_pengaduan = '$nama'");
        if (mysqli_num_rows($cek) > 0) {
            // Kategori sudah ada, redirect dengan pesan duplikat
            header("Location: kategori_pengaduan.php?pesan=tambah-duplikat");
            exit;
        }

        // Jika belum ada, lanjut insert
        $query = mysqli_query($koneksi, "INSERT INTO jenis_pengaduan (nama_jenis_pengaduan) VALUES ('$nama')");

        if ($query) {
            header("Location: kategori_pengaduan.php?pesan=tambah-berhasil");
            exit;
        } else {
            header("Location: kategori_pengaduan.php?pesan=tambah-gagal");
            exit;
        }
    } else {
        header("Location: kategori_pengaduan.php?pesan=tambah-gagal");
        exit;
    }
} else {
    header("Location: kategori_pengaduan.php");
    exit;
}
?>
