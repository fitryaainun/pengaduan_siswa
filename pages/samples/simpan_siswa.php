<?php
require_once 'koneksi.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$username = $_POST['username'];
$password = $_POST['password'];
$telp = $_POST['telp'];

$pesan = '';
$icon = '';
$redirect = '';

$cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");

if (mysqli_num_rows($cek) > 0) {
    $pesan = 'NIS sudah terdaftar! Silakan gunakan NIS lain.';
    $icon = 'error';
    $redirect = 'window.history.back();';  // kembali ke halaman sebelumnya
} else {
    $sql = mysqli_query($koneksi, "INSERT INTO siswa (nis, nama, kelas, username, password, telp) VALUES ('$nis', '$nama', '$kelas', '$username', '$password', '$telp')");
    if ($sql) {
        $pesan = 'Data siswa berhasil disimpan.';
        $icon = 'success';
        $redirect = "window.location='index.php';";  // ganti sesuai kebutuhan
    } else {
        $pesan = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        $icon = 'error';
        $redirect = 'window.history.back();';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Proses Registrasi</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
    Swal.fire({
        icon: '<?php echo $icon; ?>',
        title: '<?php echo ($icon == "success") ? "Berhasil" : "Oops..."; ?>',
        text: '<?php echo addslashes($pesan); ?>',
        confirmButtonText: 'OK'
    }).then(() => {
        <?php echo $redirect; ?>
    });
</script>

</body>
</html>
