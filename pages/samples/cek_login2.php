<?php
// cek_login2.php
require_once 'koneksi.php';
session_start();
date_default_timezone_set('Asia/Jakarta');

$username = $_POST['username'];
$password = $_POST['password'];

   // CARI AKUN DI TABEL PETUGAS
$sql  = mysqli_query(
$koneksi,
    "SELECT * FROM petugas 
    WHERE username = '$username' 
    AND password = '$password'"
    );
$data = mysqli_fetch_array($sql);

if ($data) {
    // SIMPAN SESSION
    $_SESSION['id_petugas'] = $data['id_petugas'];
    $_SESSION['username']   = $data['username'];
    $_SESSION['nama']       = $data['nama_petugas'];
    $_SESSION['level']      = $data['level'];
    $_SESSION['telp']       = $data['telp'];
    $_SESSION['foto']       = $data['foto'];

    // TENTUKAN DASHBOARD
    switch ($data['level']) {
        case 'admin':
            $redirect = '/pengaduan_siswa/admin/admin.php';
            break;
        case 'gurubk':
            $redirect = '/pengaduan_siswa/gurubk/gurubk.php';
            break;
        case 'kepsek':
            $redirect = '/pengaduan_siswa/kepsek/kepsek.php';
            break;
        default:
            echo "
            <!DOCTYPE html><html><head>
              <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head><body>
              <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: 'Level tidak dikenali!',
                    confirmButtonText: 'Kembali',
                    confirmButtonColor: '#d33'
                }).then(() => {
                    window.location = '/pengaduan_siswa/pages/samples/index2.php';
                });
              </script>
            </body></html>";
            exit;
    }

    //CATAT LOGIN DI RIWAYAT
    $waktu      = date('Y-m-d H:i:s');
    $idPetugas  = $data['id_petugas'];
    $aktivitas  = "Login ke sistem";
        mysqli_query(
            $koneksi,
            "INSERT INTO log_aktivitas (id_petugas, aktivitas, waktu)
            VALUES ('$idPetugas', '$aktivitas', '$waktu')"
        );

    // NOTIFIKASI BERHASIL
    echo "
    <!DOCTYPE html><html><head>
        <title>Login Berhasil</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head><body>
        <script>
            let notifText = 'Selamat datang, {$data['nama_petugas']}!';
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil',
                text: notifText,
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location = '{$redirect}';
            });
        </script>
    </body></html>";
    } else {
    // NOTIFIKASI GAGAL
    echo "
    <!DOCTYPE html><html><head>
        <title>Login Gagal</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head><body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: 'Username atau password salah!',
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.location = '/pengaduan_siswa/pages/samples/index2.php';
            });
        </script>
    </body></html>";
} 
?>
