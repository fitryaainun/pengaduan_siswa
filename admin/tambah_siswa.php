<?php
session_start();
if(!isset($_SESSION['nama']))
{
  die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';
$nis = $_SESSION['nis'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/vendors/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet" href="../assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.carousel.min.css">
    <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.theme.default.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                <h4 class="card-title mb-1">Tambah Siswa</h4>
              </div>
              <div class="row">
                <div class="col-12">
                  <form action="simpan_siswa.php" method="post" enctype="multipart/form-data">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>NIS</label>
                          <input type="text" name="nis" class="form-control" required>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Nama Siswa</label>
                          <input type="text" name="nama" value="" class="form-control" required>
                      </div>
                      <div class="form-group col-md-6">
  <label>Kelas *</label>
  <select class="form-control" name="kelas" required>
    <option value="">-- Pilih Kelas --</option>
    <option value="X.A TKR">X.A TKR</option>
    <option value="X.B TKR">X.B TKR</option>
    <option value="XI.A TKR">XI.A TKR</option>
    <option value="XI.B TKR">XI.B TKR</option>
    <option value="XII.A TKR">XII.A TKR</option>
    <option value="XII.B TKR">XII.B TKR</option>
    <option value="X OTKP">X OTKP</option>
    <option value="XI OTKP">XI OTKP</option>
    <option value="XII OTKP">XII OTKP</option>
  </select>
</div>

                      <div class="form-group col-md-6">
                        <label>Username</label>
                          <input type="text" name="username" value="" class="form-control">
                      </div>
                      <div class="form-group col-md-6">
                        <label>Password</label>
                          <input type="text" name="password" value="" class="form-control">
                      </div>
                      <div class="form-group col-md-6">
                        <label>Telp</label>
                          <input type="text" name="telp" value="" class="form-control">
                      </div>
                    </div>

                    <div class="form-group">
                      <input type="submit" value="Simpan" class="btn btn-primary">
                        <a href="data_siswa.php" class="btn btn-dark">Kembali</a>
                    </div>
                  </form>
                </div>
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
 /* === Light Mode Dashboard Cleanup and Final === */

/* === Full White Theme (Light Mode) === */

/* Seluruh latar belakang halaman */
body,
.main-panel,
.content-wrapper,
.page-body-wrapper,
.sidebar,
footer,
.card,
.table,
input,
select,
textarea {
  background-color: #ffffff !important;
  color: #000000 !important;
}

/* Sidebar menu teks dan ikon */
.sidebar .nav .nav-item .nav-link,
.sidebar .nav .nav-item .nav-link i.menu-icon,
.sidebar .nav .nav-item.active > .nav-link,
.sidebar .nav .nav-item.active > .nav-link .menu-title {
  color: #000000 !important;
}

/* Sidebar background aktif */
.sidebar .nav .nav-item.active > .nav-link {
  background-color: #e0e0e0 !important;
}

/* Tombol */
button,
.btn {
  color: white !important;
  border: none;
}

.btn-primary {
  background-color: #007bff !important;
}

.btn-warning {
  background-color: #ffc107 !important;
  color: #000000 !important;
}

.btn-danger {
  background-color: #dc3545 !important;
}

.btn-success {
  background-color: #28a745 !important;
}

/* Tabel baris */
tr {
  background-color: #ffffff !important;
  color: #000000 !important;
}

/* Hover tabel */
tr:hover {
  background-color: #f2f2f2 !important;
}

/* Header tabel */
thead {
  background-color: #f9f9f9 !important;
  color: #000000 !important;
}

/* Placeholder input */
::placeholder {
  color: #666666 !important;
}
/* Atur teks header tabel */
.table thead th {
  color: #000 !important;     /* Hitam */
}

/* Atur teks isi tabel */
.table tbody td {
  color: #000 !important;     /* Hitam untuk semua cell */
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



/* Mengubah warna teks 'Halaman Pengaduan yang Harus Diverifikasi' menjadi hitam */
h4.card-title {
  color: #000 !important; /* Mengubah warna teks judul menjadi hitam */
}
.modal-content {
  color: white; /* atau gunakan warna yang kamu mau */
}

 /* Mengubah background input menjadi putih dan teks hitam untuk NIS, Username, Password */
.modal-body input[type="text"],
.modal-body input[type="password"] {
  background-color: #ffffff !important; /* Background putih */
  color: #000000 !important; /* Teks hitam */
  border: 1px solid #ccc !important; /* Border abu-abu */
  padding: 10px !important; /* Padding dalam input */
}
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

.sidebar.sidebar-offcanvas {
    background-color: #d9d9d9 !important;
  }
  .card {
    background-color: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important; /* Tambahan garis hitam */
  }
</style>

<?php if (isset($_GET['status'])): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let status = "<?= $_GET['status']; ?>";
      let alertOptions = {
        'sukses': {
          icon: 'success',
          title: 'Berhasil!',
          text: 'Data siswa berhasil ditambahkan.',
          confirmButtonColor: '#3085d6'
        },
        'gagal': {
          icon: 'error',
          title: 'Gagal!',
          text: 'Terjadi kesalahan saat menambahkan data siswa.',
          confirmButtonColor: '#d33'
        },
        'duplikat-nis': {
          icon: 'warning',
          title: 'NIS Sudah Ada!',
          text: 'Silakan gunakan NIS lain.',
          confirmButtonColor: '#d33'
        },
        'username-terpakai': {
          icon: 'warning',
          title: 'Username Terpakai!',
          text: 'Silakan gunakan username lain.',
          confirmButtonColor: '#d33'
        },
        'telp-tidak-valid': {
          icon: 'warning',
          title: 'Nomor HP Tidak Valid!',
          text: 'Nomor HP harus terdiri dari 12–13 digit angka.',
          confirmButtonColor: '#d33'
        }
      };

      if (alertOptions[status]) {
        Swal.fire(alertOptions[status]);
      }
    });
  </script>
<?php endif; ?>

        <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Fitrya Ainun</span>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>