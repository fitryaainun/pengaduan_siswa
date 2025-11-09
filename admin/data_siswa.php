<?php
session_start();
if (!isset($_SESSION['nama'])) {
  die("Anda Belum Login");
}
include '../pages/samples/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Siswa</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="shortcut icon" href="../assets/images/favicon.png" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

/* Mengubah background input saat fokus menjadi lebih terang */
.modal-body input[type="text"]:focus,
.modal-body input[type="password"]:focus {
  background-color: #f8f9fa !important; /* Warna lebih terang saat fokus */
  border-color: #80bdff !important; /* Border biru terang saat fokus */
  color: #000000 !important; /* Teks hitam */
}

 /* Mengatur input yang readonly atau disabled */
input[readonly], input[disabled], select[disabled] {
  background-color: #f0f0f0 !important; /* Background abu-abu muda */
  color: #000000 !important; /* Teks hitam */
  border: 1px solid #ccc !important; /* Border abu-abu */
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
          <h4 class="card-title">Data Siswa</h4>
          <p style="color: black;">Halaman untuk mengelola data siswa</p>
            <a href="tambah_siswa.php" class="btn btn-primary btn-icon-text mb-3">
              <i class="mdi mdi-plus btn-icon-prepend"></i> Tambah Data
            </a>
          </a><br>
          <?php
          $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
          ?>

          <!-- Form pencarian -->
            <form method="GET" class="mb-3">
              <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau username..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <div class="input-group-append">
                  <button class="btn btn-primary" type="submit">Cari</button>
                </div>
              </div>
            </form>

            <?php if (!empty($search)): ?>
              <a href="lihat_guru.php" class="btn btn-secondary mb-3">
                <i class="mdi mdi-arrow-left"></i> Kembali
              </a>
            <?php endif; ?>
          <?php
            $query = mysqli_query($koneksi, "SELECT * FROM siswa");
          ?>

          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>NIS</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Username</th>
                  <th>Password</th>
                  <th>Telp</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
              <?php
                $halaman = 5;
                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                $mulai = ($page > 1) ? ($page * $halaman) - $halaman : 0;
                $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
                $whereClause = [];

                if (!empty($search)) {
                  $whereClause[] = "(nama LIKE '%$search%' OR username LIKE '%$search%')";
                }
                $whereSQL = !empty($whereClause) ? 'WHERE ' . implode(' AND ', $whereClause) : '';

                // Hitung total data
                $query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa $whereSQL");
                $total = mysqli_fetch_assoc($query_total)['total'];
                $pages = ceil($total / $halaman);

                // Ambil data
                $query = mysqli_query($koneksi, "SELECT * FROM siswa $whereSQL ORDER BY nama ASC LIMIT $mulai, $halaman");
                while ($data = mysqli_fetch_array($query)) {
                  if (empty($data)) {
                    continue;
                  } 
              ?>
  <tr>
    <td><?= htmlspecialchars($data['nis']); ?></td>
    <td><?= htmlspecialchars($data['nama']); ?></td>
    <td><?= htmlspecialchars($data['kelas']) ?></td>
    <td><?= htmlspecialchars($data['username']); ?></td>
    <td>••••••</td>
    <td><?= htmlspecialchars($data['telp']); ?></td>
    <td>
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModal<?= $data['nis'] ?>">Edit</button>
      <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapusModal<?= $data['nis'] ?>">Hapus</button>
    </td>
  </tr>

    <!-- Modal Edit Siswa -->
                <div class="modal fade" id="editModal<?= $data['nis'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $data['nis'] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form action="update_siswa.php" method="POST">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Data Siswa</h5>
                          <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="form-group">
                            <label>NIS</label>
                            <input type="text" class="form-control" value="<?= $data['nis'] ?>" readonly>
                            <input type="hidden" name="nis" value="<?= $data['nis'] ?>">
                          </div>
                          <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                          </div>
                          <div class="form-group">
                            <label>Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="<?= $data['kelas'] ?>" required>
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
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                  <!-- Modal Hapus -->
                  <div class="modal fade" id="hapusModal<?= $data['nis'] ?>" tabindex="-1" role="dialog" aria-labelledby="hapusModalLabel<?= $data['nis'] ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <form action="hapus_siswa.php" method="POST">
                          <div class="modal-header">
                            <h5 class="modal-title" id="hapusModalLabel<?= $data['nis'] ?>">Konfirmasi Hapus</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            Apakah kamu yakin ingin menghapus siswa bernama <strong><?= $data['nama'] ?></strong> (NIS: <?= $data['nis'] ?>)?
                            <input type="hidden" name="nis" value="<?= $data['nis'] ?>">
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                            <button type="button" class="btn btn-dark" data-dismiss="modal">Batal</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
              <?php } ?>
              </tbody>
            </table>

              <?php $jumlah_data_saat_ini = mysqli_num_rows($query); ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <div>
                    Menampilkan <?= $jumlah_data_saat_ini; ?> dari <?= $total; ?> data pengaduan
                  </div>
                    <nav>
                      <ul class="pagination mb-0">
                        <?php
                          $query_params = $_GET;
                          $query_params_base = $query_params;
                          unset($query_params_base['page']);
                        ?>

                        <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                          <a class="page-link" href="?<?= http_build_query(array_merge($query_params_base, ['page' => $page - 1])) ?>">Sebelumnya</a>
                        </li>

                        <?php for ($i = 1; $i <= $pages; $i++) { ?>
                          <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?<?= http_build_query(array_merge($query_params_base, ['page' => $i])) ?>"><?= $i; ?></a>
                          </li>
                        <?php } ?>

                        <li class="page-item <?= ($page >= $pages) ? 'disabled' : ''; ?>">
                          <a class="page-link" href="?<?= http_build_query(array_merge($query_params_base, ['page' => $page + 1])) ?>">Selanjutnya</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<?php if (isset($_GET['pesan'])): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let pesan = "<?= $_GET['pesan']; ?>";

    let alertOptions = {
      'hapus-berhasil': {
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data siswa berhasil dihapus.'
      },
      'hapus-gagal': {
        icon: 'error',
        title: 'Gagal!',
        text: 'Data siswa gagal dihapus.'
      },
      'tambah-berhasil': {
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data siswa berhasil ditambahkan.'
      },
      'tambah-gagal': {
        icon: 'error',
        title: 'Gagal!',
        text: 'Data siswa gagal ditambahkan.'
      },
      'edit-berhasil': {
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data siswa berhasil diedit.'
      },
      'edit-gagal': {
        icon: 'error',
        title: 'Gagal!',
        text: 'Data siswa gagal diedit.'
      },
      'username-terpakai': {
        icon: 'warning',
        title: 'Username Terpakai!',
        text: 'Silakan gunakan username lain karena sudah digunakan.'
      },
      'telp-tidak-valid': {
        icon: 'warning',
        title: 'Nomor HP Tidak Valid!',
        text: 'Nomor HP harus terdiri dari 12 sampai 13 digit angka.'
      }
    };

    if (alertOptions[pesan]) {
      Swal.fire({
        ...alertOptions[pesan],
        timer: 2500,
        showConfirmButton: false
      }).then(() => {
        const url = new URL(window.location.href);
        url.searchParams.delete('pesan');
        window.history.replaceState(null, '', url.toString());
      });
    }
  });
</script>
<?php endif; ?>
<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/misc.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
