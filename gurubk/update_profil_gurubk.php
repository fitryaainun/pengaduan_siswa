<?php
session_start();
include '../pages/samples/koneksi.php'; 

if (!isset($_SESSION['id_petugas'])) {
    header("Location: login.php");
    exit;
}

$id_petugas = $_POST['id_petugas'];
$nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
$telp = mysqli_real_escape_string($koneksi, $_POST['telp']);

if ($id_petugas != $_SESSION['id_petugas']) {
    header("Location: gurubk.php?update=unauthorized");
    exit;
}

$folder = '../assets/images/foto_petugas/';
$foto_nama_baru = '';
$update_foto = '';
$hapus_foto = isset($_POST['hapus_foto']);

// 1. Jika user centang hapus foto
if ($hapus_foto) {
    $getFoto = mysqli_query($koneksi, "SELECT foto FROM petugas WHERE id_petugas='$id_petugas'");
    $dataFoto = mysqli_fetch_assoc($getFoto);
    if ($dataFoto && $dataFoto['foto'] && $dataFoto['foto'] != 'petugas.jpg') {
        $foto_lama = $folder . $dataFoto['foto'];
        if (file_exists($foto_lama)) {
            unlink($foto_lama);
        }
    }
    $update_foto = ", foto='petugas.jpg'";
    $_SESSION['foto'] = 'petugas.jpg';
}

// 2. Jika user upload foto baru (prioritas upload jika keduanya dilakukan)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_nama_baru = 'guru_' . uniqid() . '.' . $ext;

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $target = $folder . $foto_nama_baru;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
        // Hapus foto lama jika ada (dan bukan default)
        $getFoto = mysqli_query($koneksi, "SELECT foto FROM petugas WHERE id_petugas='$id_petugas'");
        $dataFoto = mysqli_fetch_assoc($getFoto);
        if ($dataFoto && $dataFoto['foto'] && $dataFoto['foto'] != 'petugas.jpg') {
            $foto_lama = $folder . $dataFoto['foto'];
            if (file_exists($foto_lama)) {
                unlink($foto_lama);
            }
        }
        $update_foto = ", foto='$foto_nama_baru'";
        $_SESSION['foto'] = $foto_nama_baru;
    }
}

// 3. Query update tetap sesuai alurmu
$query = "UPDATE petugas SET nama_petugas='$nama_petugas', telp='$telp' $update_foto WHERE id_petugas='$id_petugas'";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['nama'] = $nama_petugas;
    $_SESSION['telp'] = $telp;
    header("Location: gurubk.php?update=success");
} else {
    header("Location: gurubk.php?update=failed");
}
exit;
?>
