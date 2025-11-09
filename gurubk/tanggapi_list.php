<?php
session_start();
$data_last_pengaduan = $_SESSION['last_pengaduan_toast'] ?? null;
unset($_SESSION['last_pengaduan_toast']); 
date_default_timezone_set('Asia/Jakarta');
if (!isset($_SESSION['nama'])) {
    die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$where = "WHERE pengaduan.status = 'proses'";
if (!empty($search)) {
    $where .= " AND (jenis_pengaduan.nama_jenis_pengaduan LIKE '%$search%' 
               OR siswa.nama LIKE '%$search%')";
}

$total_query = "
    SELECT COUNT(*) AS total
    FROM pengaduan
    JOIN siswa ON pengaduan.nis = siswa.nis
    JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan
    $where
";

$data_query = "
    SELECT pengaduan.*, 
           siswa.nama AS nama_siswa,
           siswa.kelas AS kelas_siswa,
           jenis_pengaduan.nama_jenis_pengaduan
    FROM pengaduan
    JOIN siswa ON pengaduan.nis = siswa.nis
    JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan
    $where
    ORDER BY pengaduan.id_pengaduan DESC
    LIMIT $start, $limit
";

$total_result = mysqli_query($koneksi, $total_query);
$total_data   = mysqli_fetch_assoc($total_result)['total'];
$pages        = ceil($total_data / $limit);
$query        = mysqli_query($koneksi, $data_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tanggapi Pengaduan</title>
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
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
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Daftar Pengaduan Siswa (Status: Proses)</h4>

                        <!-- FORM PENCARIAN -->
                        <form method="GET" class="row g-2 mb-4 form-container">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Cari Kata Kunci</label>
                                <input
                                    type="text"
                                    name="search"
                                    id="search"
                                    class="form-control"
                                    placeholder="Cari berdasarkan jenis pengaduan atau nama..."
                                    value="<?= htmlspecialchars($search); ?>"
                                >
                            </div>
                            <div class="col-md-2 align-self-end">
                                <button type="submit" class="btn btn-success w-100">Cari</button>
                            </div>
                        </form>

                        <?php if (!empty($search)) : ?>
                            <div class="mb-3">
                                <a href="tanggapi_list.php" class="btn btn-primary">Kembali</a>
                            </div>
                        <?php endif; ?>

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
                                if (mysqli_num_rows($query) == 0) {
                                    echo "<tr><td colspan='7' class='text-center'>Tidak ada pengaduan ditemukan.</td></tr>";
                                } else {
                                    while ($data = mysqli_fetch_assoc($query)) {
                                        $tgl_pengaduan = date('d/m/Y', strtotime($data['tgl_pengaduan']));
                                        $id_pengaduan  = $data['id_pengaduan'];
                                        ?>
                                        <tr id="row-<?= $id_pengaduan; ?>">
                                            <td><?= $tgl_pengaduan; ?></td>
                                            <td><?= htmlspecialchars($data['nama_siswa']); ?></td>
                                            <td><?= htmlspecialchars($data['kelas_siswa']); ?></td>
                                            <td><?= htmlspecialchars($data['nama_jenis_pengaduan']); ?></td>
                                            <td><?= htmlspecialchars($data['isi_laporan']); ?></td>
                                            <td id="status-<?= $id_pengaduan; ?>"><?= htmlspecialchars($data['status']); ?></td>
                                            <td>
                                                <?php if ($data['foto']) : ?>
                                                    <img src="../pages/samples/foto/<?= htmlspecialchars($data['foto']); ?>"
                                                        width="100px" alt="Foto Pengaduan"
                                                        onerror="this.onerror=null;this.src='../pages/samples/foto/pengaduan.jpg';">
                                                <?php else : ?>
                                                    <img src="../pages/samples/foto/pengaduan.jpg"
                                                        width="100px" alt="Default Foto">
                                                <?php endif; ?>
                                            </td>

                                            <td id="aksi-<?= $id_pengaduan; ?>">
                                                <button class="btn btn-warning btn-sm"
                                                        data-toggle="modal"
                                                        data-target="#tanggapiModal<?= $id_pengaduan; ?>">
                                                    Tanggapi
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal Tanggapan -->
                                        <div class="modal fade" id="tanggapiModal<?= $id_pengaduan; ?>" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" style="color: white;">Tanggapi Pengaduan</h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                    </div>
                                                    <form class="tanggapan-form" data-id="<?= $id_pengaduan; ?>">
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>ID Pengaduan</label>
                                                                <input type="text" name="id_pengaduan"
                                                                       value="<?= $id_pengaduan; ?>" class="form-control" readonly>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tanggal Tanggapan</label>
                                                                <input type="text" name="tgl_tanggapan"
                                                                       value="<?= date('d/m/Y'); ?>" class="form-control" readonly>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>ID Petugas</label>
                                                                <input type="text" name="id_petugas"
                                                                       value="<?= $_SESSION['id_petugas']; ?>" class="form-control" readonly>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tanggapan</label>
                                                                <textarea name="tanggapan" class="form-control" rows="5" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Kirim Tanggapan</button>
                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>Menampilkan <?= mysqli_num_rows($query); ?> dari <?= $total_data; ?> data pengaduan</div>
                            <nav>
                                <ul class="pagination mb-0">
                                    <?php
                                    $query_params = $_GET;
                                    unset($query_params['page']);
                                    ?>
                                    <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link"
                                           href="?<?= http_build_query(array_merge($query_params, ['page' => $page - 1])); ?>">
                                            Sebelumnya
                                        </a>
                                    </li>
                                    <?php for ($i = 1; $i <= $pages; $i++) { ?>
                                        <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                            <a class="page-link"
                                               href="?<?= http_build_query(array_merge($query_params, ['page' => $i])); ?>">
                                                <?= $i; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <li class="page-item <?= ($page >= $pages) ? 'disabled' : ''; ?>">
                                        <a class="page-link"
                                           href="?<?= http_build_query(array_merge($query_params, ['page' => $page + 1])); ?>">
                                            Selanjutnya
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>
            <footer class="footer mt-4">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Fitrya Ainun 2025</span>
                </div>
            </footer>
        </div>
    </div>
</div>

<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/misc.js"></script>
<script src="../assets/js/settings.js"></script>
<script src="../assets/js/todolist.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.tanggapan-form').forEach(form => {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const id       = this.dataset.id;
    const formData = new FormData(this);

    fetch('simpan_tanggapan.php', { method: 'POST', body: formData })
      .then(r => r.json())          
      .then(res => {
        if (res.success) {
          $('#tanggapiModal' + id).modal('hide');
          document.getElementById('status-' + id).innerText = 'selesai';
          document.getElementById('aksi-' + id).innerHTML =
            '<span class="badge badge-success">Sudah Ditanggapi</span>';

          Swal.fire({
            icon: 'success',
            title: 'Tanggapan Berhasil!',
            text: 'Pengaduan telah ditanggapi.',
            timer: 2000,
            showConfirmButton: false
          });
        } else {
          // TANGGAPAN GAGAL
          Swal.fire({
            icon: 'error',
            title: 'Tanggapan Gagal',
            text: res.message || 'Terjadi kesalahan.',
          });
        }
      })
      .catch(err => {
        Swal.fire({
          icon: 'error',
          title: 'Jaringan Bermasalah',
          text: 'Tidak bisa terhubung ke server.',
        });
      });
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
@media (max-width: 768px) {
    .form-container {
        flex-direction: column;
    }
}

label {
  display: block;
  color: white; /* Atau black, tergantung background */
  font-weight: 500;
  margin-bottom: 4px;
}
/* Ubah warna teks dan background input & textarea */
input.form-control,
textarea.form-control {
  color: black !important;
  background-color: white !important;
  border: 1px solid #ccc !important;
}

/* Supaya label terlihat (kalau modal kamu dark mode) */
label {
  color: white !important; /* atau hitam jika background modal putih */
  font-weight: 500;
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
