<?php
session_start();
require '../pages/samples/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengaduan = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan'] ?? '');
    $tanggapan    = mysqli_real_escape_string($koneksi, $_POST['tanggapan'] ?? '');
    $id_petugas   = $_SESSION['id_petugas'] ?? '';

    file_put_contents("log_debug.txt", 
        "id_pengaduan: $id_pengaduan\n" .
        "id_petugas: $id_petugas\n" .
        "tanggapan: $tanggapan\n", 
        FILE_APPEND);

    if (empty($id_pengaduan) || empty($tanggapan) || empty($id_petugas)) {
        $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Semua data wajib diisi.'];
        header('Location: tanggapan_selesai.php?pesan=tanggapan-gagal');
        exit;
    }

    // Cek apakah tanggapan sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_pengaduan = '$id_pengaduan'");

    if (mysqli_num_rows($cek) > 0) {

        $stmt = $koneksi->prepare("UPDATE tanggapan SET tanggapan = ?, tgl_tanggapan = NOW(), id_petugas = ? WHERE id_pengaduan = ?");
        $stmt->bind_param("ssi", $tanggapan, $id_petugas, $id_pengaduan);
    } else {
        
        $stmt = $koneksi->prepare("INSERT INTO tanggapan (id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) VALUES (?, NOW(), ?, ?)");
        $stmt->bind_param("isi", $id_pengaduan, $tanggapan, $id_petugas);
    }

    if ($stmt->execute()) {
    $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Tanggapan berhasil diperbarui.'];

    $aksi  = "Mengedit tanggapan untuk pengaduan ID $id_pengaduan";
    $waktu = date('Y-m-d H:i:s');
    $log_sql = "INSERT INTO log_aktivitas (id_petugas, aktivitas, waktu) VALUES ('$id_petugas', '$aksi', '$waktu')";

    if (!mysqli_query($koneksi, $log_sql)) {
        file_put_contents("log_debug.txt", "[" . date("Y-m-d H:i:s") . "] GAGAL insert log: " . mysqli_error($koneksi) . "\n", FILE_APPEND);
    } else {
        file_put_contents("log_debug.txt", "[" . date("Y-m-d H:i:s") . "] BERHASIL insert log: $aksi oleh petugas $id_petugas\n", FILE_APPEND);
    }

    header('Location: tanggapan_selesai.php?pesan=tanggapan-berhasil');
    exit;
    }
    else {
            $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Gagal memperbarui tanggapan.'];
            $stmt->close();
            header('Location: tanggapan_selesai.php?pesan=tanggapan-gagal');
            exit;
        }
    } else {
        $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Akses tidak sah.'];
        header('Location: tanggapan_selesai.php?pesan=tanggapan-gagal');
        exit;
    }
