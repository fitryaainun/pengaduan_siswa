<?php
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_gurubk'];
    $nama = $_POST['nama_gurubk'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $telp = $_POST['telp'];

    // Cek apakah ada input kosong
    if (empty($id) || empty($nama) || empty($username) || empty($password) || empty($telp)) {
        header("Location: lihat_guru.php?pesan=edit-gagal");
        exit();
    }

    // Validasi nomor HP harus 13 digit angka
    if (!preg_match("/^[0-9]{12,13}$/", $telp)) {
        header("Location: lihat_guru.php?pesan=edit-gagal");
        exit();
    }

    // Cek username duplikat
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username = '$username' AND id_petugas != '$id'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: lihat_guru.php?pesan=edit-gagal");
        exit();
    }

    // Update data
    $query = "UPDATE petugas SET 
                nama_petugas = '$nama',
                username = '$username',
                password = '$password',
                telp = '$telp'
              WHERE id_petugas = '$id' AND level = 'gurubk'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: lihat_guru.php?pesan=edit-berhasil");
    } else {
        header("Location: lihat_guru.php?pesan=edit-gagal");
    }
    exit();
} else {
    header("Location: lihat_guru.php?pesan=edit-gagal");
    exit();
}
?>
