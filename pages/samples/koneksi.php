<?php
$koneksi = mysqli_connect("localhost", "root", "", "pengaduan_siswa");
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk mencatat aktivitas guru BK
function catatAktivitas($koneksi, $id_petugas, $aktivitas) {
  $aktivitas = mysqli_real_escape_string($koneksi, $aktivitas);
  $waktu = date('Y-m-d H:i:s');
  $query = "INSERT INTO log_aktivitas (id_petugas, aktivitas, waktu) VALUES ('$id_petugas', '$aktivitas', '$waktu')";
  mysqli_query($koneksi, $query);
}
?>
