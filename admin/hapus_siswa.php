<?php
include '../pages/samples/koneksi.php';

if (isset($_POST['nis'])) {
    $nis = $_POST['nis'];
    $hapus = mysqli_query($koneksi, "DELETE FROM siswa WHERE nis='$nis'");
    
    if ($hapus) {
        header("Location: data_siswa.php?pesan=hapus-berhasil");
    } else {
        header("Location: data_siswa.php?pesan=hapus-gagal");
    }
}
?>
