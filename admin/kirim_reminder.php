<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['nama'])) {
  http_response_code(401);
  echo json_encode(['status' => 'error', 'message' => 'Anda belum login']);
  exit;
}

require_once '../pages/samples/koneksi.php';

if (empty($_POST['id_pengaduan'])) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'message' => 'ID pengaduan tidak ditemukan']);
  exit;
}

$id_pengaduan = (int)$_POST['id_pengaduan'];
$tgl          = date('Y-m-d H:i:s');

$cek = mysqli_query($koneksi, "
  SELECT COUNT(*) as jumlah FROM notifikasi 
  WHERE id_pengaduan = $id_pengaduan AND jenis = 'reminder'
");
$data = mysqli_fetch_assoc($cek);

if ($data['jumlah'] > 0) {
  echo json_encode(['status' => 'exists', 'message' => 'Reminder sudah pernah dikirim']);
  exit;
}

// Simpan reminder ke tabel notifikasi
$insert = mysqli_query($koneksi, "
  INSERT INTO notifikasi (id_pengaduan, jenis, tgl_notifikasi)
  VALUES ($id_pengaduan, 'reminder', '$tgl')
");

if ($insert) {
  echo json_encode(['status' => 'success', 'message' => 'Reminder berhasil dikirim']);
} else {
  http_response_code(500);
  echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan reminder']);
}
