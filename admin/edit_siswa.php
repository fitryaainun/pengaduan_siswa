<?php
session_start();
if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';

$nis = $_GET['nis'] ?? '';
if ($nis == '') {
    die("NIS siswa tidak ditemukan di URL.");
}

// Ambil data siswa berdasarkan NIS
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Siswa</title>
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
              <h4 class="card-title">Edit Data Siswa</h4>
              <form action="update_siswa.php" method="post" enctype="multipart/form-data">
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label>NIS Siswa</label>
                    <input type="text" name="nis" value="<?php echo $data['nis']; ?>" class="form-control" readonly>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama" value="<?php echo $data['nama']; ?>" class="form-control" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo $data['username']; ?>" class="form-control" required>
                  </div>

                  <div class="form-group col-md-6">
                    <label>Password</label>
                    <input type="text" name="password" value="<?php echo $data['password']; ?>" class="form-control" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Telp</label>
                    <input type="text" name="telp" value="<?php echo $data['telp']; ?>" class="form-control" required>
                  </div>
                </div>

                <div class="form-group">
                  <input type="submit" value="Edit Data" class="btn btn-primary">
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

    <style>
      input.form-control[readonly],
        input.form-control[disabled],
        select.form-control[disabled],
        textarea.form-control[readonly] {
            background-color: transparent !important;
            color: #fff !important;
            border: 1px solid #ced4da !important;
        }

      .form-container {
        display: flex;
        flex-direction: row;
        gap: 30px;
      }
      .left-form, .right-image {
          flex: 1;
      }
      .right-image img {
          height: 100%;
          width: 100%;
          object-fit: cover;
          border: 1px solid #ccc;
          padding: 5px;
      }
      @media (max-width: 768px) {
        .form-container {
          flex-direction: column;
        }
      }
</style>
</body>
</html>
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