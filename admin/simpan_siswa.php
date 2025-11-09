<?php
include '../pages/samples/koneksi.php';

$nis      = $_POST['nis'];
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$telp     = $_POST['telp'];

// Validasi NIS: Tidak boleh duplikat (sudah ada dan benar)
$cek_nis = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis'");
if (mysqli_num_rows($cek_nis) > 0) {
    header("Location: tambah_siswa.php?status=duplikat-nis");
    exit;
}

// Validasi Username: Tidak boleh duplikat
$cek_username = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username = '$username'");
if (mysqli_num_rows($cek_username) > 0) {
    header("Location: tambah_siswa.php?status=username-terpakai");
    exit;
}

// Validasi No HP: Hanya angka dan panjang 12-13 digit
if (!preg_match('/^[0-9]{12,13}$/', $telp)) {
    header("Location: tambah_siswa.php?status=telp-tidak-valid");
    exit;
}

$simpan = mysqli_query($koneksi, "INSERT INTO siswa (nis, nama, username, password, telp) 
VALUES ('$nis', '$nama', '$username', '$password', '$telp')");

if ($simpan) {
    header("Location: tambah_siswa.php?status=sukses");
} else {
    header("Location: tambah_siswa.php?status=gagal");
}
exit;
?>
