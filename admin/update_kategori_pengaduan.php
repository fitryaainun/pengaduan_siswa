<?php
include '../pages/samples/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_jenis_pengaduan']) ? intval($_POST['id_jenis_pengaduan']) : 0;
    $nama = isset($_POST['nama_jenis_pengaduan']) ? trim($_POST['nama_jenis_pengaduan']) : '';

    if ($id > 0 && $nama !== '') {
        $nama = mysqli_real_escape_string($koneksi, $nama);

        // Cek duplikat nama tapi kecuali data dengan id yang sama
        $cek = mysqli_query($koneksi, "SELECT * FROM jenis_pengaduan WHERE nama_jenis_pengaduan = '$nama' AND id_jenis_pengaduan != $id LIMIT 1");
        if (mysqli_num_rows($cek) > 0) {
            header("Location: kategori_pengaduan.php?pesan=edit-duplikat");
            exit;
        }

        // Update data
        $query = mysqli_query($koneksi, "UPDATE jenis_pengaduan SET nama_jenis_pengaduan = '$nama' WHERE id_jenis_pengaduan = $id");

        if ($query) {
            header("Location: kategori_pengaduan.php?pesan=edit-berhasil");
            exit;
        } else {
            header("Location: kategori_pengaduan.php?pesan=edit-gagal");
            exit;
        }
            } else {
                header("Location: kategori_pengaduan.php?pesan=edit-gagal");
                exit;
            }
        } else {
            header("Location: kategori_pengaduan.php");
            exit;
        }
