<?php
session_start();
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sanitize input
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// Query data siswa
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_array($query);

if ($data) {
    session_regenerate_id(true); 
    $_SESSION['username'] = $data['username'];
    $_SESSION['nis'] = $data['nis'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['kelas'] = $data['kelas'];
    $_SESSION['telp'] = $data['telp']; 
    $_SESSION['foto'] = $data['foto'];


    // Ambil semua pengaduan selesai milik siswa
    $qNotif = mysqli_query($koneksi, "SELECT tgl_pengaduan FROM pengaduan WHERE nis = '{$data['nis']}' AND status = 'selesai'");
    $notifikasi = [];
    while ($row = mysqli_fetch_assoc($qNotif)) {
        $notifikasi[] = "Tanggal " . date('d M Y', strtotime($row['tgl_pengaduan']));
    }

    // Simpan ke session
    $nis = $_SESSION['nis'];
    $_SESSION['toast_tanggapan'] = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE nis='$nis' AND status='selesai'"));
    $_SESSION['toast_verifikasi'] = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE nis='$nis' AND status='proses'"));
    $_SESSION['toast_ditolak'] = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE nis='$nis' AND status='tolak'"));


    // SweetAlert login sukses
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login Berhasil</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil',
                text: 'Selamat datang, {$data['nama']}!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location = '/pengaduan_siswa/pages/samples/siswa.php';
            });
        </script>
    </body>
    </html>";
    } else {
        
    // Login gagal
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login Gagal</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: 'Username atau password salah!',
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.location = '/pengaduan_siswa/pages/samples/index.php';
            });
        </script>
    </body>
    </html>";
}
?>
