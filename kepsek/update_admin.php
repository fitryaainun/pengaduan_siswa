<?php
session_start();
if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}

include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_petugas = $_POST['id_admin'];

    // Ambil data dari form
    $nama_petugas = $_POST['nama_petugas'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $telp         = $_POST['telp'];

    // Validasi nomor telepon harus 12 sampai 13 digit angka
    if (!preg_match("/^[0-9]{12,13}$/", $telp)) {
        header("Location: data_admin.php?pesan=telp-tidak-valid");
        exit;
    }

    // Cek apakah username sudah digunakan oleh admin lain
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND id_petugas != '$id_petugas' AND level = 'admin'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: data_admin.php?pesan=username-terpakai");
        exit;
    }

    // Update data tanpa menyentuh kolom level
    $query = mysqli_query($koneksi, 
        "UPDATE petugas SET 
            nama_petugas='$nama_petugas', 
            username='$username', 
            password='$password', 
            telp='$telp' 
        WHERE id_petugas='$id_petugas' AND level='admin'"
    );

    if ($query) {
        header("Location: data_admin.php?pesan=edit-berhasil");
    } else {
        header("Location: data_admin.php?pesan=edit-gagal");
    }
}
?>
