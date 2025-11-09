<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
if (!isset($_SESSION['nama'])) {
  die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';

if (isset($_SESSION['id_petugas']) && $_SESSION['level'] == 'gurubk') {
    $id_petugas = $_SESSION['id_petugas'];
    $aktivitas  = "Melihat daftar pengaduan masuk";
    catatAktivitas($koneksi, $id_petugas, $aktivitas);
}
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>WEB SISWA</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/images/favicon.png" />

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

.sidebar.sidebar-offcanvas {
    background-color: #d9d9d9 !important;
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
    <?php include 'navbar.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-panel">
      <div class="content-wrapper">
        <div class="col-lg-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Daftar Pengaduan Siswa</h4>
              <p style="color: black;">Halaman pengaduan yang harus diverifikasi</p>


              <!-- FORM PENCARIAN -->
              <form method="GET" class="row g-2 mb-4">
                <div class="col-md-4">
                  <label for="search" class="form-label">Cari Kata Kunci</label>
                  <input type="text" name="search" id="search" class="form-control"
                         placeholder="Cari berdasarkan jenis pengaduan atau nama..."
                         value="<?= htmlspecialchars($search); ?>">
                </div>
               <div class="col-md-2 align-self-end">
                                <button type="submit" class="btn btn-success w-100">Cari</button>
                            </div>
              </form>

              <?php if (!empty($search)) : ?>
                <div class="mb-3">
                  <a href="pengaduan_masuk.php" class="btn btn-secondary">Kembali</a>
                </div>
              <?php endif; ?>

<?php
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_sql = "SELECT COUNT(*) AS total
              FROM pengaduan
              JOIN siswa ON pengaduan.nis = siswa.nis
              JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan
              WHERE pengaduan.status = 'masuk'";

$data_sql  = "SELECT pengaduan.*, siswa.nama AS nama_siswa, siswa.kelas AS kelas_siswa, jenis_pengaduan.nama_jenis_pengaduan
              FROM pengaduan
              JOIN siswa ON pengaduan.nis = siswa.nis
              JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan
              WHERE pengaduan.status = 'masuk'";



if ($search) {
  $filter      = " AND (jenis_pengaduan.nama_jenis_pengaduan LIKE '%$search%' OR siswa.nama LIKE '%$search%')";
  $total_sql  .= $filter;
  $data_sql   .= $filter;
}

$total_res  = mysqli_query($koneksi, $total_sql);
$total_data = mysqli_fetch_assoc($total_res)['total'];
$pages      = ceil($total_data / $limit);

$data_sql  .= " ORDER BY pengaduan.id_pengaduan DESC LIMIT $start, $limit";
$query      = mysqli_query($koneksi, $data_sql);

if (mysqli_num_rows($query) == 0) {
  echo "<div class='alert alert-info alert-dismissible fade show' role='alert'>
          Tidak ada pengaduan yang ditemukan.
          <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
            <span aria-hidden='true'>&times;</span>
          </button>
        </div>";
}
?>

  <!-- TABEL -->
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Jenis Pengaduan</th>
          <th>Isi Pengaduan</th>
          <th>Status</th>
          <th>Foto</th>
          <th>Aksi</th>
        </tr>
      </thead>
          <tbody>
            <?php
              while ($data = mysqli_fetch_array($query)) {
              $tgl = date('d/m/Y', strtotime($data['tgl_pengaduan']));
              echo "<tr>
                <td>{$tgl}</td>
                <td>{$data['nama_siswa']}</td>
                <td>" . htmlspecialchars($data['kelas_siswa']) . "</td>
                <td>{$data['nama_jenis_pengaduan']}</td>
                <td>{$data['isi_laporan']}</td>
                <td>{$data['status']}</td>
                <td>
          <img src='../pages/samples/foto/".htmlspecialchars($data['foto'])."' width='100px' 
               onerror=\"this.onerror=null;this.src='../pages/samples/foto/pengaduan.jpg';\">
        </td>
                <td>
                  <a href='detail_pengaduan.php?id={$data['id_pengaduan']}' class='btn btn-primary btn-sm'>
                    Detail &amp; Tangani
                  </a>
                </td>
              </tr>";
                    }
            ?>
           </tbody>
    </table>
  </div>

  <!-- PAGINATION -->
  <div class="d-flex justify-content-between align-items-center mt-3">
    <div>
    Menampilkan <?= mysqli_num_rows($query); ?> dari <?= $total_data; ?> data pengaduan
    </div>
      <nav>
        <?php
          $qparams = $_GET;
            unset($qparams['page']);
        ?>
       <ul class="pagination mb-0">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
          <a class="page-link"
            href="?<?= http_build_query(array_merge($qparams, ['page' => $page - 1])) ?>">
            Sebelumnya
          </a>
        </li>
        <?php for ($i = 1; $i <= $pages; $i++) { ?>
          <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
            <a class="page-link"
              href="?<?= http_build_query(array_merge($qparams, ['page' => $i])) ?>">
        <?= $i; ?>
            </a>
          </li>
        <?php } ?>
          <li class="page-item <?= ($page >= $pages) ? 'disabled' : ''; ?>">
            <a class="page-link"
              href="?<?= http_build_query(array_merge($qparams, ['page' => $page + 1])) ?>">
              Selanjutnya
            </a>
          </li>
      </ul>
    </nav>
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

  <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="../assets/js/off-canvas.js"></script>
  <script src="../assets/js/hoverable-collapse.js"></script>
  <script src="../assets/js/misc.js"></script>
  <script src="../assets/js/settings.js"></script>
  <script src="../assets/js/todolist.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

if (isset($_SESSION['alert_verif'])):
  $icon  = ($_SESSION['alert_verif'] === 'sukses') ? 'success' : 'error';
  $title = ($_SESSION['alert_verif'] === 'sukses') ? 'Berhasil!' : 'Gagal!';
  $text  = ($_SESSION['alert_verif'] === 'sukses') ? 'Pengaduan berhasil diverifikasi!' : 'Pengaduan gagal diverifikasi.';
?>
<script>
Swal.fire({
  icon: '<?= $icon; ?>',
  title: '<?= $title; ?>',
  text: '<?= $text; ?>',
  timer: 2000,
  showConfirmButton: false
});
</script>
<?php unset($_SESSION['alert_verif']); endif; ?>

<?php

if (isset($_SESSION['sweetalert'])): ?>
<script>
Swal.fire({
  icon: '<?= $_SESSION['sweetalert']['icon']; ?>',
  title: '<?= $_SESSION['sweetalert']['title']; ?>',
  text: '<?= $_SESSION['sweetalert']['text']; ?>',
  timer: 2000,
  showConfirmButton: false
});
</script>
<?php unset($_SESSION['sweetalert']); ?>
<?php elseif (isset($_SESSION['alert_tolak'])): 
  $icon  = ($_SESSION['alert_tolak'] === 'sukses') ? 'success' : 'error';
  $title = ($_SESSION['alert_tolak'] === 'sukses') ? 'Berhasil!' : 'Gagal!';
  $text  = ($_SESSION['alert_tolak'] === 'sukses') ? 'Pengaduan berhasil ditolak!' : 'Pengaduan gagal ditolak.';
?>
<script>
Swal.fire({
  icon: '<?= $icon; ?>',
  title: '<?= $title; ?>',
  text: '<?= $text; ?>',
  timer: 2000,
  showConfirmButton: false
});
</script>
<?php unset($_SESSION['alert_tolak']); endif; ?>

</body>
</html>
