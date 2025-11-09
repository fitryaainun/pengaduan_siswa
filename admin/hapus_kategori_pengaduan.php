<?php
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_jenis_pengaduan']) ? intval($_POST['id_jenis_pengaduan']) : 0;

    if ($id > 0) {

        $query = mysqli_query($koneksi, "DELETE FROM jenis_pengaduan WHERE id_jenis_pengaduan = $id");

        if ($query) {
            header("Location: kategori_pengaduan.php?pesan=hapus-berhasil");
            exit;
        } else {
            header("Location: kategori_pengaduan.php?pesan=hapus-gagal");
            exit;
        }
    } else {
        header("Location: kategori_pengaduan.php?pesan=hapus-gagal");
        exit;
    }
} else {
    header("Location: kategori_pengaduan.php");
    exit;
}
