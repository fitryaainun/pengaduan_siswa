<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'koneksi.php';

$tgl = date('Y-m-d');
$nis = $_POST['nis'];
$jenis = $_POST['jenis_pengaduan'];
$isi = $_POST['isi_laporan'];
$foto = $_FILES['foto']['name'];
$file = $_FILES['foto']['tmp_name'];
$status = 'masuk';

// Validasi isi_laporan
$kata_kasar = ['bodoh', 'goblok', 'anjing', 'bangsat', 'tolol', 'babi'];
$max_char = 500;
echo "<!DOCTYPE html>
<html>
<head>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head>
<body>";

// 1. Cek panjang isi laporan
if (strlen($isi) > $max_char) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Isi laporan terlalu panjang!',
            text: 'Maksimal $max_char karakter.'
        }).then(() => {
            window.history.back();
        });
    </script>";
    echo "</body></html>";
    exit;
}

// 2. Cek kata kasar
foreach ($kata_kasar as $kata) {
    if (stripos($isi, $kata) !== false) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gunakan bahasa yang sopan!',
                text: 'Terdeteksi kata tidak pantas dalam laporan.'
            }).then(() => {
                window.history.back();
            });
        </script>";
        echo "</body></html>";
        exit;
    }
}

// 3. Cek huruf kapital berlebihan
$huruf_besar = preg_replace('/[^A-Z]/', '', $isi);
$total_huruf = strlen(preg_replace('/[^A-Za-z]/', '', $isi));
$persen_caps = ($total_huruf > 0) ? (strlen($huruf_besar) / $total_huruf * 100) : 0;

if ($persen_caps > 80) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Terlalu banyak huruf kapital!',
            text: 'Gunakan huruf besar secukupnya (bukan semua huruf besar).'
        }).then(() => {
            window.history.back();
        });
    </script>";
    echo "</body></html>";
    exit;
}

// Ganti spasi & filter nama file
$foto = str_replace(" ", "_", $foto);
$foto = preg_replace("/[^a-zA-Z0-9_.]/", "", $foto);
$target = "foto/" . $foto;

// Proses upload dan simpan
if (!empty($foto) && move_uploaded_file($file, $target)) {
    $sql = mysqli_query($koneksi, "INSERT INTO pengaduan(tgl_pengaduan, nis, id_jenis_pengaduan, isi_laporan, foto, status) 
    VALUES ('$tgl', '$nis', '$jenis', '$isi', '$foto', '$status')");
} else {
    // Jika tidak ada foto yang diupload atau gagal upload, simpan tanpa foto
    $sql = mysqli_query($koneksi, "INSERT INTO pengaduan(tgl_pengaduan, nis, id_jenis_pengaduan, isi_laporan, foto, status) 
    VALUES ('$tgl', '$nis', '$jenis', '$isi', '', '$status')");
}
$_SESSION['show_pengaduan_baru_toast'] = true;
$_SESSION['id_pengaduan_baru'] = mysqli_insert_id($koneksi);

if ($sql) {
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Data berhasil disimpan',
            text: 'Terimakasih sudah menulis pengaduan',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location = 'siswa.php';
        });
    </script>";
} else {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal menyimpan data!',
            text: '" . mysqli_error($koneksi) . "'
        }).then(() => {
            window.history.back();
        });
    </script>";
}

echo "</body></html>";
?>