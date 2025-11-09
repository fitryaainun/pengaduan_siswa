<?php
require '../pages/samples/koneksi.php';
session_start();

$nama_petugas = $_POST['nama_gurubk'];
$username = $_POST['username'];
$password = $_POST['password'];
$telp = $_POST['telp'];
$level = 'gurubk';

// Validasi nomor telepon harus 12 sampai 13 digit
if (!preg_match("/^[0-9]{12,13}$/", $telp)) {
    header("Location: tambah_gurubk.php?status=telp-tidak-valid");
    exit();
}

// Cek username sudah ada atau belum
$cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: tambah_gurubk.php?status=duplikat");
    exit();
}

// Simpan data
$query = mysqli_query($koneksi, "INSERT INTO petugas (nama_petugas, username, password, level, telp) 
    VALUES ('$nama_petugas', '$username', '$password', '$level', '$telp')");

if ($query) {
    header("Location: tambah_gurubk.php?status=sukses");
} else {
    header("Location: tambah_gurubk.php?status=gagal");
}
exit();
?>
