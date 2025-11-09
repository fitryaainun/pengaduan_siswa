<?php
session_start();
if(!isset($_SESSION['nama']))
{
  die("Anda Belum Login");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Corona Admin</title>
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/vendors/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet" href="../../assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../../assets/vendors/owl-carousel-2/owl.carousel.min.css">
    <link rel="stylesheet" href="../../assets/vendors/owl-carousel-2/owl.theme.default.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />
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
                            <div class="d-flex flex-row justify-content-between">
                                <h4 class="card-title mb-1">Detail Pengaduan</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                    <form action="" method="post" enctype="multipart/form-data">

                                    <?php
                                    require 'koneksi.php';
                                    $sql = mysqli_query($koneksi, "SELECT * FROM pengaduan, tanggapan  WHERE tanggapan.id_pengaduan='$_GET[id]'and 
                                    tanggapan.id_pengaduan=pengaduan.id_pengaduan");
                                    $cek= mysqli_num_rows($sql);
                                    if ($cek < 1) //jika tidak ditemukan
                                    {
                                        echo "<font color='red'>Mohon bersabar, pengaduan belum ditanggapi</font>";
                                    }
                                    else
                                        {
                                            if ($data = mysqli_fetch_array($sql)) 
                                            {
                                        ?>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Tanggal Tanggapan</label>
                                                <input type="text" name="tgl_pengaduan" value="<?php echo $data['tgl_tanggapan']; ?>" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>Tulis Pengaduan</label>
                                            <textarea class="form-control" rows="7" name="isi_laporan" readonly=""><?php echo $data['isi_laporan']; ?>
                                            </textarea>
                                        </div>

                                        <div class="form-group">
                                            <label>Tulis Tanggapan</label>
                                            <textarea class="form-control" rows="7" name="isi_laporan" readonly=""><?php echo $data['tanggapan']; ?>
                                            </textarea>
                                        </div>

                                        <?php } }?>
                                        <div class="form-group cols-sm-6">
                                            <a href="daftar_pengaduan.php" class="btn btn-primary btn-icon-spilt">
                                            < class="icon text-white-50">
                                            <i class="fas fa-arrow-left"></i>
                                        </span>
                                        <span class="text">Kembali</span>
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<script>
  (() => {
    'use strict';
    window.addEventListener('load', () => {
      const forms = document.querySelectorAll('form');

      forms.forEach(form => {
        form.classList.add('needs-validation');
        form.setAttribute('novalidate', true);

        form.addEventListener('submit', event => {
          const requiredInputs = form.querySelectorAll('[required]');
          let valid = true;

          requiredInputs.forEach(input => {
            if (!input.value.trim()) {
              valid = false;
              input.classList.add('is-invalid');
              let feedback = input.nextElementSibling;

              if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.textContent = 'Silahkan isi terlebih dahulu';
                input.after(feedback);
              } else {
                feedback.textContent = 'Silahkan isi terlebih dahulu';
              }
            } else {
              input.classList.remove('is-invalid');
              input.classList.add('is-valid');
            }
          });

          if (!valid) {
            event.preventDefault();
            event.stopPropagation();
          }

          form.classList.add('was-validated');
        });
      });
    });
  })();
</script>

<style>
    input[readonly], select[disabled], textarea[readonly] {
        background-color: transparent !important;
        color: #fff;
        border: 1px solid #ced4da;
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

        <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Fitrya Ainun</span>
            </div>
        </footer>
    </div>
</div>

<script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../../assets/vendors/chart.js/Chart.min.js"></script>
<script src="../../assets/vendors/progressbar.js/progressbar.min.js"></script>
<script src="../../assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
<script src="../../assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="../../assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
<script src="../../assets/js/off-canvas.js"></script>
<script src="../../assets/js/hoverable-collapse.js"></script>
<script src="../../assets/js/misc.js"></script>
<script src="../../assets/js/settings.js"></script>
<script src="../../assets/js/todolist.js"></script>
<script src="../../assets/js/dashboard.js"></script>
</body>
</html>