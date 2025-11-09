<?php
session_start();
include '../pages/samples/koneksi.php'; 

if (!isset($_SESSION['id_petugas'])) {
    header("Location: admin.php");
    exit;
}

$id_petugas = $_POST['id_petugas'];
$nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
$telp = mysqli_real_escape_string($koneksi, $_POST['telp']);

$update_foto = "";

//  Upload Foto Baru 
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $folder = "../assets/images/foto_petugas/";
    $nama_file = basename($_FILES["foto"]["name"]);
    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $nama_baru = uniqid() . "." . $ekstensi;
    $target_file = $folder . $nama_baru;

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        $update_foto = ", foto='$nama_baru'";
        $_SESSION['foto'] = $nama_baru;
    }
}

//  Hapus Foto Jika Diminta
$hapusFoto = isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1';
if ($hapusFoto) {
    $update_foto = ", foto='petugas.jpg'";
    $_SESSION['foto'] = 'petugas.jpg';
}

if ($id_petugas != $_SESSION['id_petugas']) {
    header("Location: gurubk.php?update=unauthorized");
    exit;
}

$query = "UPDATE petugas SET nama_petugas='$nama_petugas', telp='$telp' $update_foto WHERE id_petugas='$id_petugas'";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['nama'] = $nama_petugas;
    $_SESSION['telp'] = $telp;
    header("Location: admin.php?update=success");
} else {
    header("Location: admin.php?update=failed");
}
exit;
?>
