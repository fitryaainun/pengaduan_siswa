<?php
session_start();
if(!isset($_SESSION['nama'])) {
  die("Anda Belum Login");
}
include 'koneksi.php';
$nis = $_SESSION['nis'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Tambah Pengaduan</title>
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/vendors/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../../assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../../assets/vendors/owl-carousel-2/owl.carousel.min.css">
  <link rel="stylesheet" href="../../assets/vendors/owl-carousel-2/owl.theme.default.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
  /* Latar belakang utama halaman */
body,
.main-panel,
.content-wrapper,
.page-body-wrapper {
  background-color: #ffffff !important;
  color: #000000 !important;
}

/* Sidebar */
.sidebar {
  background-color: #d9d9d9 !important;
  color: #000000 !important;
}

.sidebar .nav .nav-item .nav-link {
  color: #333333 !important;
}

.sidebar .nav .nav-item.active > .nav-link {
  background-color: #e0e0e0 !important;
  color: #000000 !important;
}

.sidebar .nav .nav-item.active > .nav-link i,
.sidebar .nav .nav-item.active > .nav-link .menu-title {
  color: #000000 !important;
}

.sidebar .nav .nav-item .nav-link i.menu-icon {
  color: #444444 !important;
}



/* Footer */
footer,
footer p,
footer span,
footer div {
  background-color: #ffffff !important;
  color: #000000 !important;
}

  body {
    background-color: #ffffff !important;
  }

  .main-panel, .content-wrapper {
    background-color: #ffffff !important;
  }

  footer, .footer, .footer-wrapper {
    background-color: #ffffff !important;
    color: #000000 !important;
  }


  body {
    background-color: #ffffff !important;
  }

  .main-panel, .content-wrapper {
    background-color: #ffffff !important;
  }

  footer, .footer, .footer-wrapper {
    background-color: #ffffff !important;
    color: #000000 !important;
  }

  body,
  .main-panel,
  .content-wrapper,
  footer,
  .footer,
  .footer-wrapper {
    background-color: #ffffff !important;
    color: #000 !important;
  }

  /* Normal: menu utama "Pengaduan" */
.sidebar .nav .nav-item .nav-link {
  background-color: transparent !important;
  color: #212529 !important; /* warna teks normal */
}

/* Saat hover: jangan hitam */
.sidebar .nav .nav-item .nav-link:hover {
  background-color: #e9ecef !important; /* warna hover yang terang */
  color: #000 !important;
}

/* Saat aktif atau submenu sedang terbuka */
.sidebar .nav .nav-item .nav-link[aria-expanded="true"] {
  background-color: #dee2e6 !important;
  color: #000 !important;
}
.card {
    background-color: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important; /* Tambahan garis hitam */
  }
</style>


</head>
<body>
  
<div class="container-scroller">
  <?php include 'sidebar.php'; ?>
  <?php include 'navbar.php'; ?>

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="d-flex flex-row justify-content-between">
                <h4 class="card-title mb-1">Tambah Pengaduan</h4>
              </div>
              <div class="row">
                <div class="col-12">
                  <form id="formPengaduan" action="simpan_pengaduan.php" method="post" enctype="multipart/form-data">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Tanggal Pengaduan</label>
                        <input type="text" name="tgl_pengaduan" value="<?php echo date('d/m/y'); ?>" class="form-control" readonly>
                      </div>
                      <div class="form-group col-md-6">
                        <label>NIS</label>
                        <input type="text" name="nis" value="<?php echo htmlspecialchars($nis); ?>" class="form-control" readonly>
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Jenis Pengaduan</label>
                        <select name="jenis_pengaduan" class="form-control" required>
                          <option value="">-- Pilih Jenis Pengaduan --</option>
                          <?php
                          $query = mysqli_query($koneksi, "SELECT id_jenis_pengaduan, nama_jenis_pengaduan FROM jenis_pengaduan");
                          while ($row = mysqli_fetch_assoc($query)) {
                            echo '<option value="' . htmlspecialchars($row['id_jenis_pengaduan']) . '">' . htmlspecialchars($row['nama_jenis_pengaduan']) . '</option>';
                          }
                          ?>
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Unggah Foto</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg, .jpeg, .png, .gif">
                        <small class="form-text text-muted">*tipe yang bisa di-upload adalah: .jpg, .jpeg, .png, .gif</small>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Tulis Pengaduan</label>
                      <textarea class="form-control" rows="7" name="isi_laporan" required></textarea>
                    </div>

                    <div class="form-group">
                      <input type="submit" value="Simpan" class="btn btn-primary">
                      <button type="button" class="btn btn-warning" id="btnReset">Kosongkan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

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

<script>
(() => {
  'use strict';
  window.addEventListener('load', () => {
    const form = document.getElementById('formPengaduan');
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
})();

// SweetAlert untuk tombol reset
const resetBtn = document.getElementById('btnReset');
resetBtn.addEventListener('click', function () {
  Swal.fire({
    title: 'Kosongkan formulir?',
    text: 'Data yang sudah diisi akan dihapus!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, kosongkan',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      const form = document.getElementById('formPengaduan');
      form.reset();
      form.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
        el.classList.remove('is-valid', 'is-invalid');
      });
      Swal.fire({
        icon: 'success',
        title: 'Form dikosongkan',
        showConfirmButton: false,
        timer: 1000
      });
    }
  });
});
</script>

<style>
input[readonly], select[disabled], textarea[readonly] {
  background-color: transparent !important;
  color: #fff;
  border: 1px solid #ced4da;
}
@media (max-width: 768px) {
  .form-container {
    flex-direction: column;
  }
}

/* Ubah background halaman tambah pengaduan jadi putih */
.content-wrapper {
  background-color: #ffffff !important;
  color: #000000 !important;
}

/* Card/form background jadi putih juga */
.card {
  background-color: #ffffff !important;
  color: #000000 !important;
}

/* Input, select, textarea warna terang */
.form-control,
.form-select,
textarea {
  background-color: #f9f9f9 !important;
  color: #000000 !important;
  border: 1px solid #ced4da;
}

/* Label teks tetap gelap */
label {
  color: #000000 !important;
}
.card-title {
  color: #000000 !important; /* hitam agar terlihat di latar putih */
}

</style>
</body>
</html>
