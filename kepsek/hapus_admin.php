<?php
session_start();
if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}

include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_petugas = $_POST['id_petugas'];

    // Cek dulu apakah yang akan dihapus benar level 'admin'
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id_petugas' AND level='admin'");
    if (mysqli_num_rows($cek) === 0) {
        header("Location: data_admin.php?pesan=hapus-gagal");
        exit;
    }

    $hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id_petugas='$id_petugas' AND level='admin'");

    if ($hapus) {
        header("Location: data_admin.php?pesan=hapus-berhasil");
    } else {
        header("Location: data_admin.php?pesan=hapus-gagal");
    }
}
?>
