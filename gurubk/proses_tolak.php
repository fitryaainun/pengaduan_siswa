<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include '../pages/samples/koneksi.php';

$id_petugas = $_SESSION['id_petugas'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pengaduan = $_POST['id_pengaduan'] ?? null;
    $alasan       = trim($_POST['alasan'] ?? '');

    if (!$id_pengaduan || !$id_petugas || $alasan === '') {

        $_SESSION['alert_tolak'] = 'gagal';

        $_SESSION['sweetalert'] = [
            'icon'  => 'error',
            'title' => 'Gagal',
            'text'  => 'Data tidak lengkap atau sesi petugas hilang.'
        ];
        header('Location: pengaduan_masuk.php');
        exit;
    }

    // validasi kata kasar
    $kata_kasar = ['bodoh', 'goblok', 'anjing', 'bajingan', 'tolol', 'bangsat'];
    foreach ($kata_kasar as $kata) {
        if (stripos($alasan, $kata) !== false) {
            $_SESSION['sweetalert'] = [
                'icon'  => 'error',
                'title' => 'Gagal',
                'text'  => 'Alasan penolakan mengandung kata tidak pantas.'
            ];
            header('Location: pengaduan_masuk.php');
            exit;
        }
    }

     // ambil data pengaduan untuk toast
    $data_query = mysqli_query($koneksi, "
    SELECT p.nis, j.nama_jenis_pengaduan 
    FROM pengaduan p
    JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
    WHERE p.id_pengaduan = '$id_pengaduan'
    ");
    $data = mysqli_fetch_assoc($data_query);
    $nis = $data['nis'];
    $jenis_pengaduan = $data['nama_jenis_pengaduan'];

    // update status & alasan penolakan
    $alasan_esc = mysqli_real_escape_string($koneksi, $alasan);
    $query = mysqli_query(
        $koneksi,
        "UPDATE pengaduan 
         SET status = 'tolak',
             alasan_penolakan = '$alasan_esc'
         WHERE id_pengaduan = '$id_pengaduan'"
    );

    if ($query) {
        // catat di log aktivitas (jika ada fungsi)
        if (function_exists('catatAktivitas')) {
            $aktivitas = "Menolak pengaduan ID $id_pengaduan. Alasan: $alasan";
            catatAktivitas($koneksi, $id_petugas, $aktivitas);
        }

            $tgl_notif = date('Y-m-d H:i:s');
            $insert_notif = mysqli_query($koneksi, "
                INSERT INTO notifikasi (id_pengaduan, jenis, tgl_notifikasi) 
                VALUES ('$id_pengaduan', 'tolak', '$tgl_notif')
            ");

            $_SESSION['show_pengaduan_baru_toast'] = true; 

            if (!isset($_SESSION['aksi_pengaduan'])) {
                $_SESSION['aksi_pengaduan'] = [
                    'verifikasi' => ['ids' => []],
                    'ditanggapi' => ['ids' => []],
                    'ditolak'    => ['ids' => []]
                ];
            }

        $_SESSION['aksi_pengaduan']['ditolak']['ids'][] = $id_pengaduan;

        $_SESSION['alert_tolak'] = 'sukses';

        $_SESSION['sweetalert'] = [
            'icon'  => 'success',
            'title' => 'Pengaduan Ditolak',
            'text'  => 'Alasan penolakan berhasil disimpan.'
        ];
    } else {
        $_SESSION['alert_tolak'] = 'gagal';
        $_SESSION['sweetalert'] = [
            'icon'  => 'error',
            'title' => 'Gagal',
            'text'  => 'Terjadi kesalahan di database.'
        ];
    }

    header('Location: pengaduan_masuk.php');
    exit;
}

header('Location: pengaduan_masuk.php');
exit;
?>
