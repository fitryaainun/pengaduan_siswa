<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../pages/samples/koneksi.php';
$nis = $_SESSION['nis'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>WEB SISWA</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/vendors/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.carousel.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.theme.default.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/images/favicon.png" />
</head>

<body>
<div class="container-scroller">
  <?php include 'navbar.php';?>
  <?php include 'sidebar.php';?>

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="d-flex flex-row justify-content-between">
                <h4 class="card-title mb-1">Detail Pengaduan</h4>
              </div>

              <div class="row">
                <?php
                  $query = mysqli_query($koneksi, "
                    SELECT p.*, j.nama_jenis_pengaduan, j.id_jenis_pengaduan 
                    FROM pengaduan p 
                    LEFT JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan 
                    WHERE p.id_pengaduan = '$_GET[id]'
                  ");              
                  $data = mysqli_fetch_array($query);
                  if ($data):
                    $foto = $data['foto'];
  $fotoPath = '../pages/samples/foto/';
  $fotoSrc = (!empty($foto) && file_exists($fotoPath . $foto)) ? $fotoPath . $foto : $fotoPath . 'pengaduan.jpg';
?>
                <div class="col-md-8">
                  <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                      <label>Tanggal Pengaduan</label>
                        <input type="text" name="tgl_pengaduan"
                          value="<?php echo date('d/m/Y', strtotime($data['tgl_pengaduan'])); ?>"
                          class="form-control" readonly>
                    </div>

                    <div class="form-group">
                      <label>Jenis Pengaduan</label>
                      <select name="id_jenis_pengaduan" class="form-control" disabled>
                        <option>-- Pilih Jenis Pengaduan --</option>
                        <?php
                          $jenisResult = mysqli_query($koneksi, "SELECT * FROM jenis_pengaduan");
                          while ($jenis = mysqli_fetch_assoc($jenisResult)) {
                            $selected = ($jenis['id_jenis_pengaduan'] == $data['id_jenis_pengaduan']) ? 'selected' : '';
                            echo "<option value='{$jenis['id_jenis_pengaduan']}' $selected>{$jenis['nama_jenis_pengaduan']}</option>";
                          }
                        ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Tulis Pengaduan</label>
                      <textarea class="form-control" rows="7" name="isi_laporan" readonly><?php echo htmlspecialchars($data['isi_laporan']); ?></textarea>
                    </div>

                    <div class="form-group">
                      <a href="pengaduan_masuk.php" class="btn btn-primary">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                      </a>

                      <button type="button"
                        class="btn btn-info"
                        id="btnVerifikasi"
                        data-id="<?php echo $data['id_pengaduan']; ?>">
                        <i class="mdi mdi-check"></i> Proses Verifikasi
                      </button>

                      <button type="button"
                        class="btn btn-danger"
                        id="btnTolak"
                        data-id="<?php echo $data['id_pengaduan']; ?>">
                        <i class="mdi mdi-close"></i> Tolak Pengaduan
                      </button>
                    </div>
                  </form>
                </div>

                <div class="col-md-4">
  <label>Bukti Foto</label><br>
  <img 
    src="<?= $fotoSrc ?>" 
    width="100%" 
    class="img-fluid border p-2 mt-2">
</div>
<?php endif; ?>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="d-sm-flex justify-content-center justify-content-sm-between">
        <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">
          Copyright © Fitrya Ainun
        </span>
      </div>
    </footer>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

<script>
document.getElementById('btnVerifikasi').addEventListener('click', function () {
  const idPengaduan = this.dataset.id;
  Swal.fire({
    title: 'Apakah Anda yakin?',
    text: 'Anda akan memverifikasi pengaduan ini!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, verifikasi!',
    cancelButtonText: 'Tidak'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'proses.php?id=' + idPengaduan;
    }
  });
});
</script>

<script>
document.getElementById('btnTolak').addEventListener('click', function () {
  const idPengaduan = this.dataset.id;

  Swal.fire({
    title: 'Tolak Pengaduan',
    input: 'textarea',
    inputLabel: 'Alasan Penolakan',
    inputPlaceholder: 'Tulis alasan Anda di sini...',
    inputAttributes: {
      'aria-label': 'Tulis alasan penolakan'
    },
    showCancelButton: true,
    confirmButtonText: 'Tolak Sekarang',
    cancelButtonText: 'Batal',
    inputValidator: (value) => {
      if (!value.trim()) {
        return 'Alasan penolakan harus diisi!';
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'proses_tolak.php';

      const inputId = document.createElement('input');
      inputId.type = 'hidden';
      inputId.name = 'id_pengaduan';
      inputId.value = idPengaduan;

      const inputAlasan = document.createElement('input');
      inputAlasan.type = 'hidden';
      inputAlasan.name = 'alasan';
      inputAlasan.value = result.value;

      form.appendChild(inputId);
      form.appendChild(inputAlasan);
      document.body.appendChild(form);
      form.submit();
    }
  });
});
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

  input[readonly], select[disabled], textarea[readonly] {
    background-color: transparent !important;
    color: #fff;
    border: 1px solid #ced4da;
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
</body>
</html>