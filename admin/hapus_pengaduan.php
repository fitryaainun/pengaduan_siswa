<?php
session_start();
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengaduan = $_POST['id_pengaduan'];

    // Ambil nama file foto sebelum hapus data
    $getFoto = mysqli_query($koneksi, "SELECT foto FROM pengaduan WHERE id_pengaduan='$id_pengaduan'");
    $data = mysqli_fetch_assoc($getFoto);

    // Hapus data pengaduan dari database
    $query = mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id_pengaduan='$id_pengaduan'");

    if ($query) {
        
        if (!empty($data['foto']) && file_exists("../foto/" . $data['foto'])) {
            unlink("../foto/" . $data['foto']);
        }

        header("Location: daftar_pengaduan.php?pesan=hapus-berhasil");
    } else {
        header("Location: daftar_pengaduan.php?pesan=hapus-gagal");
    }
} else {
    header("Location: daftar_pengaduan.php");
}
?>
