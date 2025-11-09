<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['nis'])) {
    header("Location: siswa.php");
    exit;
}

$nis = $_POST['nis'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
$telp = mysqli_real_escape_string($koneksi, $_POST['telp']);

$folder_rel = '/pengaduan_siswa/assets/images/foto_siswa/';
$folder = $_SERVER['DOCUMENT_ROOT'] . $folder_rel;
$foto_nama_baru = '';
$update_foto = '';
$hapus_foto = isset($_POST['hapus_foto']);

// 1. Hapus Foto jika dicentang
if ($hapus_foto) {
    $getFoto = mysqli_query($koneksi, "SELECT foto FROM siswa WHERE nis='$nis'");
    $dataFoto = mysqli_fetch_assoc($getFoto);
    if ($dataFoto && $dataFoto['foto'] && $dataFoto['foto'] != 'siswa.jpg') {
        $foto_lama = $folder . $dataFoto['foto'];
        if (file_exists($foto_lama)) {
            unlink($foto_lama);
        }
    }
    $update_foto = ", foto='siswa.jpg'";
    $_SESSION['foto'] = 'siswa.jpg';
}

// Jika hapus_foto aktif, lewati proses upload
if ($hapus_foto) {
    goto UPDATE_DATA;
}


// 2. Upload Foto Baru (menggantikan foto lama)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_nama_baru = 'siswa_' . uniqid() . '.' . $ext;

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

   $target = $folder . $foto_nama_baru;

if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
    // Hapus foto lama jika bukan default
    $getFoto = mysqli_query($koneksi, "SELECT foto FROM siswa WHERE nis='$nis'");
    $dataFoto = mysqli_fetch_assoc($getFoto);
    if ($dataFoto && $dataFoto['foto'] && $dataFoto['foto'] != 'siswa.jpg') {
        $foto_lama = $folder . $dataFoto['foto'];
        if (file_exists($foto_lama)) {
            unlink($foto_lama);
        }
    }
    $update_foto = ", foto='$foto_nama_baru'";
    $_SESSION['foto'] = $foto_nama_baru;
} else {
    error_log("Gagal upload: " . $_FILES['foto']['tmp_name'] . " ke " . $target);
}

}

// 3. Query update
UPDATE_DATA:
$query = "UPDATE siswa SET nama='$nama', kelas='$kelas', telp='$telp' $update_foto WHERE nis='$nis'";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['nama'] = $nama;
    $_SESSION['kelas'] = $kelas;
    $_SESSION['telp'] = $telp;
    header("Location: siswa.php?update=success");
} else {
    header("Location: siswa.php?update=failed");
}
exit;
?>
