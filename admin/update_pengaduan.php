<?php
session_start();

if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}

include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengaduan = $_POST['id_pengaduan'];
    $id_jenis_pengaduan = trim($_POST['id_jenis_pengaduan']);
    $isi_laporan = trim($_POST['isi_laporan']);
    $status = $_POST['status'];

    // Validasi: Tidak boleh kosong
    if ($id_jenis_pengaduan === '' || $isi_laporan === '') {
        header("Location: daftar_pengaduan.php?pesan=kosong");
        exit;
    }

    // Ambil data lama dari database
    $query_lama = mysqli_query($koneksi, "SELECT id_jenis_pengaduan, isi_laporan FROM pengaduan WHERE id_pengaduan = '$id_pengaduan'");
    $data_lama = mysqli_fetch_assoc($query_lama);

    // Cek apakah ada perubahan
    if (
        $data_lama['id_jenis_pengaduan'] == $id_jenis_pengaduan &&
        $data_lama['isi_laporan'] === $isi_laporan
    ) {
        header("Location: daftar_pengaduan.php?pesan=tidak-ada-perubahan");
        exit;
    }

    // Lakukan update
    $query = mysqli_query($koneksi, "UPDATE pengaduan SET 
        id_jenis_pengaduan = '$id_jenis_pengaduan', 
        isi_laporan = '$isi_laporan', 
        status = '$status' 
        WHERE id_pengaduan = '$id_pengaduan'");

    if ($query) {
        header("Location: daftar_pengaduan.php?pesan=edit-berhasil");
    } else {
        header("Location: daftar_pengaduan.php?pesan=edit-gagal");
    }
}
?>
