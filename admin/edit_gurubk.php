<?php
include '../pages/samples/koneksi.php';
session_start();

if (isset($_POST['submit'])) {
    $id = $_POST['id_petugas'];
    $nama_gurubk = $_POST['nama_gurubk'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $telp = $_POST['telp'];

    // Query untuk update data
    $query = "UPDATE petugas SET nama_petugas='$nama_gurubk', username='$username', password='$password', telp='$telp' WHERE id_petugas='$id'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: lihat_guru.php?status=edit-berhasil");
    } else {
        header("Location: lihat_guru.php?status=edit-gagal");
    }
    exit();
}

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id_petugas = intval($_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id_petugas'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru BK</title>
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="container">
    <h4>Edit Guru BK</h4>
    <form action="edit_gurubk.php" method="post">
        <input type="hidden" name="id_petugas" value="<?= $data['id_petugas'] ?>">
        <div class="form-group">
            <label>Nama Guru BK</label>
            <input type="text" name="nama_gurubk" class="form-control" value="<?= $data['nama_petugas'] ?>" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="text" name="password" class="form-control" value="<?= $data['password'] ?>" required>
        </div>
        <div class="form-group">
            <label>Telp</label>
            <input type="text" name="telp" class="form-control" value="<?= $data['telp'] ?>" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>

<?php if (isset($_GET['status'])): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      <?php if ($_GET['status'] == 'edit-berhasil'): ?>
        Swal.fire({
          icon: 'success',
          title: 'Berhasil!',
          text: 'Data guru BK berhasil diperbarui.',
          confirmButtonColor: '#3085d6'
        });
      <?php elseif ($_GET['status'] == 'edit-gagal'): ?>
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: 'Terjadi kesalahan saat memperbarui data.',
          confirmButtonColor: '#d33'
        });
      <?php endif; ?>
    });
  </script>
  
<?php endif; ?>
<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/misc.js"></script>
<script src="../assets/js/settings.js"></script>
</body>
</html>
