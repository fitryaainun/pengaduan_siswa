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
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>WEB ADMIN</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/vendors/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.carousel.min.css">
  <link rel="stylesheet" href="../assets/vendors/owl-carousel-2/owl.theme.default.min.css">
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

/* Tombol Reminder (warna biru) */
.remind-btn {
  visibility: visible !important;
  opacity: 1 !important;
  pointer-events: auto !important;
  background-color: #007bff;  /* Biru terang */
  color: white !important;    /* Teks putih agar kontras */
}

/* Tombol Terkirim (warna abu-abu dengan teks hitam) */
.btn[disabled] {
  opacity: 1 !important;
  pointer-events: none !important;
  background-color: #44484bff !important;  /* Abu-abu untuk tombol disabled */
  color: black !important;  /* Teks hitam */
}

/* Tombol Reminder ketika disabled (jika sudah Terkirim) */
.remind-btn.disabled {
  background-color: #44484bff !important;  /* Tombol disabled berwarna abu-abu */
  color: black !important;  /* Teks hitam untuk tombol disabled */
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
          <div class="alert alert-info d-flex align-items-center mt-3" style="font-size: 14px;">
            <i class="mdi mdi-information-outline me-2"></i>
            Tombol <strong>Reminder</strong> hanya muncul untuk pengaduan dengan status <strong>masuk</strong>.
          </div>
            <p style="color: black;">Halaman untuk mengelola daftar pengaduan siswa</p>

          <!-- Form Filter -->
          <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
              <label for="dari" class="form-label">Dari Tanggal</label>
              <input type="date" name="dari" id="dari" class="form-control" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
            </div>
            <div class="col-md-3">
              <label for="sampai" class="form-label">Sampai Tanggal</label>
              <input type="date" name="sampai" id="sampai" class="form-control" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
            </div>
            <div class="col-md-4">
              <label for="search" class="form-label">Cari Kata Kunci</label>
              <input type="text" name="search" id="search" class="form-control" placeholder="Cari pengaduan..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            </div>
            <div class="col-md-2 align-self-end">
              <button type="submit" class="btn btn-success w-100">Filter</button>
            </div>
          </form>

          <?php if (!empty($_GET['search']) || !empty($_GET['dari']) || !empty($_GET['sampai']) || isset($_GET['status'])): ?>
            <a href="daftar_pengaduan.php" class="btn btn-secondary mb-3">
              <i class="mdi mdi-arrow-left"></i> Kembali
            </a>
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
                  <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody>
              <?php
                $halaman = 5;
                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                $mulai = ($page > 1) ? ($page * $halaman) - $halaman : 0;

                $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
                $dari = isset($_GET['dari']) ? $_GET['dari'] : '';
                $sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';
                $status = isset($_GET['status']) ? $_GET['status'] : '';

                $whereClause = [];

                if (!empty($search)) {
                  $whereClause[] = "(siswa.nama LIKE '%$search%' OR jenis_pengaduan.nama_jenis_pengaduan LIKE '%$search%' OR pengaduan.isi_laporan LIKE '%$search%')";
                }

                if (!empty($dari) && !empty($sampai)) {
                  $whereClause[] = "pengaduan.tgl_pengaduan BETWEEN '$dari' AND '$sampai'";
                } elseif (!empty($dari)) {
                  $whereClause[] = "pengaduan.tgl_pengaduan >= '$dari'";
                } elseif (!empty($sampai)) {
                  $whereClause[] = "pengaduan.tgl_pengaduan <= '$sampai'";
                }

                if (!empty($status)) {
                  $whereClause[] = "pengaduan.status = '$status'";
                }

                $whereSQL = '';
                if (!empty($whereClause)) {
                  $whereSQL = 'WHERE ' . implode(' AND ', $whereClause);
                }

                $query_total = mysqli_query($koneksi, "
                  SELECT COUNT(*) as total 
                  FROM pengaduan 
                  JOIN siswa ON pengaduan.nis = siswa.nis 
                  JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan 
                  $whereSQL
                ");
                $total = mysqli_fetch_assoc($query_total)['total'];
                $pages = ceil($total / $halaman);

                $query = mysqli_query($koneksi, "
  SELECT pengaduan.*, siswa.nama, siswa.kelas AS kelas_siswa, jenis_pengaduan.nama_jenis_pengaduan 
  FROM pengaduan 
  JOIN siswa ON pengaduan.nis = siswa.nis 
  JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan
  $whereSQL
  ORDER BY pengaduan.tgl_pengaduan DESC 
  LIMIT $mulai, $halaman
");


                while ($data = mysqli_fetch_array($query)) {
                  $id_pengaduan = (int)$data['id_pengaduan'];

    $reminder_query = mysqli_query($koneksi, "
        SELECT tgl_notifikasi
        FROM notifikasi
        WHERE id_pengaduan = $id_pengaduan
          AND jenis = 'reminder'
        ORDER BY tgl_notifikasi DESC
        LIMIT 1
    ");

    $reminder_sent = false;      
    $reminder_expired = false; 

    if ($row = mysqli_fetch_assoc($reminder_query)) {
        $reminder_sent = true;
        $selisih_hari_reminder = floor((time() - strtotime($row['tgl_notifikasi'])) / 86400);
        if ($selisih_hari_reminder >= 3) $reminder_expired = true;
    }

    $selisih_hari_pengaduan = floor((time() - strtotime($data['tgl_pengaduan'])) / 86400);
              ?>
                <tr>
                  <td><?= htmlspecialchars($data['tgl_pengaduan']) ?></td>
                  <td><?= htmlspecialchars($data['nama']) ?></td>
                  <td><?= htmlspecialchars($data['kelas_siswa']); ?></td>
                  <td><?= htmlspecialchars($data['nama_jenis_pengaduan']) ?></td>
                  <td><?= nl2br(htmlspecialchars($data['isi_laporan'])) ?></td>
                  <td><?= htmlspecialchars($data['status']) ?></td>
                 <td>
                  <?php
                    $foto = $data['foto'];
                    $foto_path = (!empty($foto) && file_exists("../pages/samples/foto/" . $foto))
                      ? "../pages/samples/foto/" . $foto
                      : "../pages/samples/foto/pengaduan.jpg";
                  ?>
                  <img src="<?= $foto_path ?>" width="100px" style="object-fit: cover; border-radius: 8px;">
                </td>

                 <?php
                  
                  $tgl_pengaduan = new DateTime($data['tgl_pengaduan']);
                  $hari_ini = new DateTime();
                  $selisih = $hari_ini->diff($tgl_pengaduan)->days;
                ?>

                <td style="text-align:center;">
                  <?php
                    if ($data['status'] === 'masuk' && $selisih_hari_pengaduan >= 5) {
                        if ($reminder_sent && !$reminder_expired) {
                      
                            echo '<button class="btn btn-sm btn-light disabled" style="color: black; background-color: #867e7eff; opacity: 1; visibility: visible;">Terkirim</button>';


                        } else {
                  ?>
                            <button class="btn btn-sm btn-outline-primary remind-btn"
                                    data-id="<?= $data['id_pengaduan']; ?>"
                                    data-nama="<?= htmlspecialchars($data['nama']); ?>"
                                    data-jenis="<?= htmlspecialchars($data['nama_jenis_pengaduan']); ?>">
                              Reminder
                            </button>
                  <?php
                        }
                    } else {
                        echo '<label class="badge badge-inverse-secondary" style="opacity:.7;">Tidak Ada Aksi</label>';
                    }
                  ?>
                  </td>
                </tr>

                <!-- Modal Hapus -->
                <div class="modal fade" id="hapusModal<?= $data['id_pengaduan'] ?>" tabindex="-1" role="dialog">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <form action="hapus_pengaduan.php" method="POST">
                        <div class="modal-header">
                          <h5 class="modal-title">Konfirmasi Hapus</h5>
                          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          Apakah kamu yakin ingin menghapus pengaduan ID <strong><?= $data['id_pengaduan'] ?></strong>?
                          <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan'] ?>">
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              <?php } ?>
              </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-3">
              <div>
                Menampilkan <?= mysqli_num_rows($query); ?> dari <?= $total; ?> data pengaduan
              </div>
              <nav>
                <ul class="pagination mb-0">
                  <?php
                    $query_params = $_GET;
                    unset($query_params['page']);
                  ?>
                  <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($query_params, ['page' => $page - 1])) ?>">Sebelumnya</a>
                  </li>
                  <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                      <a class="page-link" href="?<?= http_build_query(array_merge($query_params, ['page' => $i])) ?>"><?= $i; ?></a>
                    </li>
                  <?php endfor; ?>
                  <li class="page-item <?= ($page >= $pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($query_params, ['page' => $page + 1])) ?>">Selanjutnya</a>
                  </li>
                </ul>
              </nav>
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
              text: 'Data berhasil dihapus.'
            },
            'hapus-gagal': {
              icon: 'error',
              title: 'Gagal!',
              text: 'Data gagal dihapus.'
            },
            'edit-berhasil': {
              icon: 'success',
              title: 'Berhasil!',
              text: 'Data berhasil diedit.'
            },
            'edit-gagal': {
              icon: 'error',
              title: 'Gagal!',
              text: 'Data gagal diedit.'
            },
            'kosong': {
              icon: 'warning',
              title: 'Form Tidak Boleh Kosong!',
              text: 'Silakan isi data dengan benar, tidak boleh hanya spasi.'
            },
            'tidak-ada-perubahan': {
              icon: 'info',
              title: 'Tidak Ada Perubahan',
              text: 'Data yang Anda kirimkan sama seperti sebelumnya.'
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
        </div>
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
<script src="../assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/misc.js"></script>
<script src="../assets/js/settings.js"></script>
<script src="../assets/js/todolist.js"></script>
<script src="../assets/js/dashboard.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {
  $('.remind-btn').on('click', function () {
    const id    = $(this).data('id');
    const nama  = $(this).data('nama');
    const jenis = $(this).data('jenis');

    Swal.fire({
      title: 'Kirim Reminder?',
      html : `Pengaduan dari <strong>${nama}</strong> (<em>${jenis}</em>) akan dikirim ke Guru BK.`,
      icon : 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, kirim!',
      cancelButtonText : 'Batal'
    }).then((result) => {

      if (result.isConfirmed) {
        $.post('kirim_reminder.php', { id_pengaduan: id })
          .done(() => {
            Swal.fire({
              icon : 'success',
              title: 'Terkirim!',
              text : 'Guru BK sudah diingatkan.',
              timer: 2000,
              showConfirmButton: false
            });

            // Tombol "Terkirim" tetap terlihat meski disabled
            $('.remind-btn[data-id="'+id+'"]')
              .removeClass('btn-outline-info')
              .addClass('btn-light disabled')
              .prop('disabled', true)
              .text('Terkirim')
              .css('opacity', '1')  // Pastikan tombol tetap terlihat
              .css('visibility', 'visible')  // Pastikan tombol tetap terlihat
              .css('background-color', '#6c757d')  // Pastikan tombol disabled berwarna abu-abu
              .css('color', 'black');  // Pastikan teks tombol disabled hitam
          })
          .fail(() => {
            Swal.fire('Gagal', 'Terjadi kesalahan menyimpan reminder.', 'error');
          });

          
      }
    });
  });
});
</script>


</body>
</html>
