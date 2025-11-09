<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pengaduan'])) {
  $id_pengaduan = $_POST['id_pengaduan'];

  // Cek apakah data ada
  $cek = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_pengaduan='$id_pengaduan'");
  $data = mysqli_fetch_assoc($cek);

  if ($data) {
    // Hapus foto jika ada
    if (!empty($data['foto']) && file_exists('../samples/foto/' . $data['foto'])) {
      unlink('../samples/foto/' . $data['foto']);
    }

    // Hapus dari database
    mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id_pengaduan='$id_pengaduan'");

    $_SESSION['flash'] = [
      'tipe' => 'success',
      'pesan' => 'Pengaduan berhasil dihapus.'
    ];
  } else {
    $_SESSION['flash'] = [
      'tipe' => 'danger',
      'pesan' => 'Pengaduan tidak ditemukan.'
    ];
  }
}

header('Location: daftar_pengaduan.php');
exit;
