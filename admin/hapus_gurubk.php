<?php
include '../pages/samples/koneksi.php';

if (isset($_POST['id_petugas'])) {
    $id_petugas = $_POST['id_petugas'];
    $hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id_petugas='$id_petugas' AND level='gurubk'");

    if ($hapus) {
        header("Location: lihat_guru.php?pesan=hapus-berhasil");
    } else {
        header("Location: lihat_guru.php?pesan=hapus-gagal");
    }
}
?>
