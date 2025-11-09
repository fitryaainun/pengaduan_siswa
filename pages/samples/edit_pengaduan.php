<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengaduan        = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan']);
    $id_jenis_pengaduan  = mysqli_real_escape_string($koneksi, $_POST['id_jenis_pengaduan']);
    $isi_laporan         = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);

    // Validasi input kosong
    if (empty($id_jenis_pengaduan) || empty($isi_laporan)) {
        $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Semua field harus diisi.'];
        header('Location: /pengaduan_siswa/pages/samples/daftar_pengaduan.php');
        exit;
    }

    // Default query tanpa ganti foto
    $query = "UPDATE pengaduan SET id_jenis_pengaduan = ?, isi_laporan = ? WHERE id_pengaduan = ?";
    $params = [$id_jenis_pengaduan, $isi_laporan, $id_pengaduan];
    $types = "isi";

    // Cek apakah ada file foto baru yang di-upload
    if (!empty($_FILES['foto']['name'])) {
        $folder = "../samples/fopath/";
        $foto_baru = time() . '_' . basename($_FILES['foto']['name']);
        $tmp_file = $_FILES['foto']['tmp_name'];

        // Ambil foto lama
        $cek = mysqli_query($koneksi, "SELECT foto FROM pengaduan WHERE id_pengaduan = '$id_pengaduan'");
        $data = mysqli_fetch_assoc($cek);
        $foto_lama = $data['foto'];

        // Upload foto baru
        if (move_uploaded_file($tmp_file, $folder . $foto_baru)) {
            // Hapus foto lama jika ada
            if (!empty($foto_lama) && file_exists($folder . $foto_lama)) {
                unlink($folder . $foto_lama);
            }

            // Tambahkan update foto ke query
            $query = "UPDATE pengaduan SET id_jenis_pengaduan = ?, isi_laporan = ?, foto = ? WHERE id_pengaduan = ?";
            $params = [$id_jenis_pengaduan, $isi_laporan, $foto_baru, $id_pengaduan];
            $types = "issi";
        } else {
            $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Upload foto gagal.'];
            header('Location: /pengaduan_siswa/pages/samples/daftar_pengaduan.php');
            exit;
        }
    }

    // Eksekusi prepared statement
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $_SESSION['flash'] = ['tipe' => 'success', 'pesan' => 'Pengaduan berhasil diperbarui.'];
    } else {
        $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Gagal memperbarui pengaduan.'];
    }

    $stmt->close();
    header('Location: /pengaduan_siswa/pages/samples/daftar_pengaduan.php');
    exit;
} else {
    $_SESSION['flash'] = ['tipe' => 'danger', 'pesan' => 'Akses tidak sah.'];
    header('Location: /pengaduan_siswa/pages/samples/halaman_utama_pengaduan.php');
    exit;
}
