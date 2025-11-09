<?php
include '../pages/samples/koneksi.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$telp     = $_POST['telp'];
$level    = 'admin';

// Validasi nomor telepon harus 12 sampai 13 digit angka
if (!preg_match("/^[0-9]{12,13}$/", $telp)) {
    header("Location: tambah_admin.php?status=telp-tidak-valid");
    exit;
}

// Cek apakah username sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: tambah_admin.php?status=duplikat");
    exit;
}

// Simpan data
$query = mysqli_query($koneksi, "INSERT INTO petugas (nama_petugas, username, password, telp, level) 
VALUES ('$nama', '$username', '$password', '$telp', '$level')");

if ($query) {
    header("Location: tambah_admin.php?status=sukses");
} else {
    header("Location: tambah_admin.php?status=gagal");
}
?>
