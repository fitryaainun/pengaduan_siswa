<?php
session_start();
include '../pages/samples/koneksi.php';

// Hapus semua data dari tabel notifikasi
$query = mysqli_query($koneksi, "DELETE FROM notifikasi");

if ($query) {
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'error' => mysqli_error($koneksi)]);
}
