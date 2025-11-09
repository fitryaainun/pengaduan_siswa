<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include '../pages/samples/koneksi.php';
header('Content-Type: application/json');

// Validasi input dan session
if (!isset($_POST['id_pengaduan']) || !isset($_POST['tanggapan']) || !isset($_SESSION['id_petugas'])) {
    http_response_code(400);
    echo "Data tidak lengkap atau sesi tidak valid!";
    exit;
}

$id_pengaduan = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan']);
$tanggapan = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);
$id_petugas = $_SESSION['id_petugas'];
$tgl_tanggapan = date('Y-m-d');

/* ---------- VALIDASI KOSONG ---------- */
if ($tanggapan === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Tanggapan tidak boleh kosong.'
    ]);
    exit;
}

/* ---------- VALIDASI KATA KASAR ---------- */
$badwords = ['anjing','bangsat','kontol','tolol','goblok'];
foreach ($badwords as $bad) {
    if (stripos($tanggapan, $bad) !== false) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Tanggapan mengandung kata tidak pantas.'
        ]);
        exit;
    }
}

// Simpan tanggapan
$query = "INSERT INTO tanggapan (id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) 
          VALUES ('$id_pengaduan', '$tgl_tanggapan', '$tanggapan', '$id_petugas')";

if (mysqli_query($koneksi, $query)) {
    $update = mysqli_query($koneksi, "UPDATE pengaduan SET status='selesai' WHERE id_pengaduan='$id_pengaduan'");
    

    if ($update) {
        // Tambahkan log aktivitas
        $aktivitas = "Menanggapi pengaduan dengan ID: $id_pengaduan";
        $waktu = date('Y-m-d H:i:s');
        mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_petugas, aktivitas, waktu) VALUES ('$id_petugas', '$aktivitas', '$waktu')");

        // Setelah update status pengaduan ke 'tanggapi'
            $tgl_notif = date('Y-m-d H:i:s');
            $insert_notif = mysqli_query($koneksi, "
                INSERT INTO notifikasi (id_pengaduan, jenis, tgl_notifikasi) 
                VALUES ('$id_pengaduan', 'tanggapi', '$tgl_notif')
            ");

        $_SESSION['show_pengaduan_baru_toast'] = true; 

        $result = mysqli_query($koneksi, "
            SELECT p.nis, j.nama_jenis_pengaduan 
            FROM pengaduan p
            JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
            WHERE p.id_pengaduan = '$id_pengaduan'
        ");
        $data_pengaduan = mysqli_fetch_assoc($result);
        $nis = $data_pengaduan['nis'] ?? '-';
        $jenis_pengaduan = $data_pengaduan['nama_jenis_pengaduan'] ?? '-';

if (!isset($_SESSION['aksi_pengaduan'])) {
    $_SESSION['aksi_pengaduan'] = [
        'verifikasi' => ['ids' => []],
        'ditanggapi' => ['ids' => []],
        'ditolak'    => ['ids' => []]
    ];
}

// Tambahkan ID pengaduan ke kategori 'ditanggapi'
$_SESSION['aksi_pengaduan']['ditanggapi']['ids'][] = $id_pengaduan;


        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Tanggapan tersimpan, tapi gagal update status.']);
    }
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan tanggapan.']);

}
?>
