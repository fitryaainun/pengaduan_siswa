<?php
session_start();
include '../pages/samples/koneksi.php';

if (!isset($_SESSION['id_petugas'])) {
    header("Location: kepsek.php");
    exit;
}

$id_petugas = $_POST['id_petugas'];
$nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
$telp = mysqli_real_escape_string($koneksi, $_POST['telp']);

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
$hapusFoto = isset($_POST['hapus_foto']) ? true : false;

$queryFoto = "";
$fotoBaru = $_SESSION['foto']; // default dari session

// jika upload foto baru
if (!empty($foto)) {
    $ekstensi = pathinfo($foto, PATHINFO_EXTENSION);
    $namaBaru = 'kepsek_' . uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmp, '../assets/images/foto_petugas/' . $namaBaru);

    // hapus foto lama jika bukan default
    if ($fotoBaru !== 'petugas.jpg' && file_exists('../assets/images/foto_petugas/' . $fotoBaru)) {
        unlink('../assets/images/foto_petugas/' . $fotoBaru);
    }

    $queryFoto = ", foto = '$namaBaru'";
    $fotoBaru = $namaBaru;
}

// jika centang hapus foto
if ($hapusFoto) {
    if ($fotoBaru !== 'petugas.jpg' && file_exists('../assets/images/foto_petugas/' . $fotoBaru)) {
        unlink('../assets/images/foto_petugas/' . $fotoBaru);
    }
    $fotoBaru = 'petugas.jpg';
    $queryFoto = ", foto = 'petugas.jpg'";
}

$query = "UPDATE petugas SET nama_petugas='$nama_petugas', telp='$telp' $queryFoto WHERE id_petugas='$id_petugas'";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['nama'] = $nama_petugas;
    $_SESSION['telp'] = $telp;
    $_SESSION['foto'] = $fotoBaru;
    header("Location: kepsek.php?update=success");
} else {
    header("Location: kepsek.php?update=failed");
}
exit;
?>
