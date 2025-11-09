<?php
session_start();
if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';

$id_pengaduan = $_GET['id'] ?? '';
if ($id_pengaduan == '') {
    die("ID Pengaduan tidak ditemukan di URL.");
}

$query = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_pengaduan='$id_pengaduan'");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Pengaduan</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/images/favicon.png" />
</head>

<body>
<div class="container-scroller">
  <?php include 'navbar.php'; ?>
  <?php include 'sidebar.php'; ?>

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Edit Pengaduan</h4>
              <form action="update_pengaduan.php" method="post" enctype="multipart/form-data">
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>ID Pengaduan</label>
                    <input type="text" name="id_pengaduan" value="<?php echo $data['id_pengaduan']; ?>" class="form-control" readonly>
                  </div>

                  <div class="form-group col-md-4">
                    <label>NIS</label>
                    <input type="text" name="nis" value="<?php echo $data['nis']; ?>" class="form-control">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Jenis Pengaduan</label>
                    <input type="text" name="jenis_pengaduan" value="<?php echo $data['jenis_pengaduan']; ?>" class="form-control">
                  </div>
                  <div class="form-group col-md-4">
                    <label>Tanggal Pengaduan</label>
                    <input type="date" name="tgl_pengaduan" value="<?php echo $data['tgl_pengaduan']; ?>" class="form-control">
                  </div>

                  <div class="form-group col-md-6">
                    <label>Isi Pengaduan</label>
                    <textarea class="form-control" name="isi_pengaduan" required><?php echo $data['isi_laporan']; ?></textarea>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Status</label>
                    <select class="form-control" name="status" required>
                      <option value="Terkonfirmasi" <?php echo ($data['status'] == 'Terkonfirmasi') ? 'selected' : ''; ?>>Terkonfirmasi</option>
                      <option value="Belum Terkonfirmasi" <?php echo ($data['status'] == 'Belum Terkonfirmasi') ? 'selected' : ''; ?>>Belum Terkonfirmasi</option>
                    </select>
                  </div>

                  <div class="form-group col-md-12">
                    <label>Foto Pengaduan</label>
                    <input type="file" name="foto" class="form-control">
                    <br>
                    <img src="../pages/samples/foto/<?php echo $data['foto']; ?>" alt="Foto Pengaduan" width="100" height="100">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                  </div>
                </div>
                <div class="form-group">
                  <input type="submit" value="Simpan" class="btn btn-primary">
                  <input type="reset" value="Kosongkan" class="btn btn-warning">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="d-sm-flex justify-content-center justify-content-sm-between">
        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © Fitrya Ainun</span>
      </div>
    </footer>
  </div>
</div>

<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../assets/vendors/chart.js/Chart.min.js"></script>
<script src="../assets/vendors/progressbar.js/progressbar.min.js"></script>
<script src="../assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
<script src="../assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="../assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/misc.js"></script>
<script src="../assets/js/settings.js"></script>
<script src="../assets/js/todolist.js"></script>
<script src="../assets/js/dashboard.js"></script>

<style>
  input[readonly] {
    background-color: transparent !important;
    color: #fff;
    border: 1px solid #ced4da;
  }
</style>

</body>
</html>
