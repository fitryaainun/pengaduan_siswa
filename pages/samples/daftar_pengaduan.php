<?php
session_start();
if (!isset($_SESSION['nama'])) {
  die("Anda Belum Login");
}
include 'koneksi.php';
$nis = $_SESSION['nis'];

// ambil jenis pengaduan
$jenis_pengaduan_result = mysqli_query($koneksi, "SELECT * FROM jenis_pengaduan");
$jenis_options = [];
  while ($row = mysqli_fetch_assoc($jenis_pengaduan_result)) {
$jenis_options[$row['id_jenis_pengaduan']] = $row['nama_jenis_pengaduan'];
}

// pagination & filter
$limit  = 5;
$page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';

// hitung total data
$sql_total = "SELECT COUNT(*) AS total
              FROM pengaduan p
              JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
              WHERE p.nis = '$nis'";
if ($search) $sql_total .= " AND (j.nama_jenis_pengaduan LIKE '%$search%' OR p.isi_laporan LIKE '%$search%')";
if ($status) $sql_total .= " AND p.status = '$status'";
$total  = mysqli_fetch_assoc(mysqli_query($koneksi, $sql_total))['total'];
$pages  = ceil($total / $limit);

// query data pengaduan + alasan_penolakan
$sql = "SELECT p.*, j.nama_jenis_pengaduan, p.alasan_penolakan
        FROM pengaduan p
        JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
        WHERE p.nis = '$nis'";
if ($search) $sql .= " AND (j.nama_jenis_pengaduan LIKE '%$search%' OR p.isi_laporan LIKE '%$search%')";
if ($status) $sql .= " AND p.status = '$status'";
$sql .= " ORDER BY p.id_pengaduan DESC LIMIT $limit OFFSET $offset";
$query                 = mysqli_query($koneksi, $sql);
$jumlah_data_saat_ini  = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Pengaduan Siswa</title>
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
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

</style>
  <link rel="shortcut icon" href="../../assets/images/favicon.png"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- CSS print & tampilan -->
  <style>
    .print-only { display: none; }
    @media print {
      body, table, th, td {
        color: #000 !important;
        border: 1px solid #000 !important;
      }
      thead th {
        background-color: #f2f2f2 !important;
        color: #000 !important;
      }
      h3, h4, h6, p, strong {
        color: #000 !important;
      }
      body {
        background: #fff !important;
      }
    }

    .modal-title,
label {
  color: #fff; /* Atau gunakan warna terang seperti #f8f9fa */
}

.modal-body {
  color: #fff; /* atau warna terang */
}
.sidebar.sidebar-offcanvas {
    background-color: #d9d9d9 !important;
  }
  .card {
    background-color: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important; /* Tambahan garis hitam */
  }
  .card-title {
  color: #000000 !important; /* hitam agar terlihat di latar putih */
}

</style>

</head>
<body>
<div class="container-scroller">
  <?php include 'sidebar.php'; ?>
  <?php include 'navbar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Daftar Pengaduan Siswa</h4>

          <!-- filter -->
          <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
              <label>Kata Kunci</label>
              <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Cari pengaduan...">
            </div>
            <div class="col-md-3">
              <label>Status</label>
              <select name="status" class="form-control">
                <option value="">Semua</option>
                <option value="proses"  <?= $status=='proses'  ? 'selected':''; ?>>Proses</option>
                <option value="selesai" <?= $status=='selesai' ? 'selected':''; ?>>Selesai</option>
                <option value="tolak"   <?= $status=='tolak'   ? 'selected':''; ?>>Tolak</option>
              </select>
            </div>
            <div class="col-md-2 align-self-end">
              <button type="submit" class="btn btn-success w-100">Filter</button>
            </div>
          </form>

          <?php if ($search || $status): ?>
            <div class="mb-3"><a href="daftar_pengaduan.php" class="btn btn-primary">Kembali</a></div>
          <?php endif; ?>

          <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['tipe']; ?> alert-dismissible fade show">
              <?= $_SESSION['flash']['pesan']; ?>
              <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
          <?php unset($_SESSION['flash']); endif; ?>

          <?php if (!$jumlah_data_saat_ini): ?>
            <div class="alert alert-info">Tidak ada pengaduan ditemukan.</div>
          <?php else: ?>
      <div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Jenis Pengaduan</th>
                <th>Isi Pengaduan</th>
                <th>Status</th>
                <th>Foto</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($data['tgl_pengaduan'])); ?></td>
                    <td><?= htmlspecialchars($_SESSION['nama']); ?></td>
                    <td><?= htmlspecialchars($data['nama_jenis_pengaduan']); ?></td>
                    <td><?= htmlspecialchars($data['isi_laporan']); ?></td>
                    <td><?= htmlspecialchars($data['status']); ?></td>
                    <td>
                        <?php
                            $foto = $data['foto'];
                            $foto_path = (!empty($foto) && file_exists("foto/" . $foto)) 
                                ? "foto/" . $foto 
                                : "foto/pengaduan.jpg";
                        ?>
                        <img src="<?= $foto_path ?>" width="100" height="100" style="object-fit: cover; border-radius: 8px;">
                    </td>

                    <td style="text-align: center; vertical-align: middle;">
                        <!-- Tombol Edit -->
                        <?php if ($data['status'] === 'masuk'): ?>
                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModal<?= $data['id_pengaduan']; ?>">Edit</button>
                        <?php else: ?>
                            <button class="btn btn-dark btn-sm" disabled>Edit</button>
                        <?php endif; ?>

                        <!-- Tombol Lihat Tanggapan -->
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#lihatModal<?= $data['id_pengaduan']; ?>">Lihat Tanggapan</button>

                        <!-- Tombol Hapus -->
                        <?php if ($data['status'] === 'masuk'): ?>
                            <form action="hapus_pengaduan.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                                <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-danger btn-sm" disabled>Hapus</button>
                        <?php endif; ?>
                    </td>
                </tr>

                 <!-- Modal EDIT -->
<div class="modal fade" id="editModal<?= $data['id_pengaduan']; ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="edit_pengaduan.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Edit Pengaduan</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan']; ?>">

          <!-- Jenis Pengaduan -->
          <div class="form-group">
            <label>Jenis Pengaduan</label>
            <select name="id_jenis_pengaduan" class="form-control" required>
              <?php foreach ($jenis_options as $id => $nama): ?>
                <option value="<?= $id; ?>" <?= $id == $data['id_jenis_pengaduan'] ? 'selected' : ''; ?>>
                  <?= htmlspecialchars($nama); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Isi Laporan -->
          <div class="form-group">
            <label>Isi Laporan</label>
            <textarea name="isi_laporan" class="form-control" required><?= htmlspecialchars($data['isi_laporan']); ?></textarea>
          </div>

          <!-- Foto Pengaduan -->
          <div class="form-group">
            <label>Foto Pengaduan</label><br>
            <?php if (!empty($data['foto'])): ?>
              <img src="../samples/foto/<?= $data['foto']; ?>" width="100" alt="Foto Lama">
            <?php else: ?>
              <span class="text-muted">Tidak ada foto</span><br>
            <?php endif; ?>
            <input type="file" name="foto" class="form-control mt-2">
            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>


                  <!-- Modal LIHAT (tanggapan / alasan penolakan) -->
                  <div class="modal fade" id="lihatModal<?= $data['id_pengaduan']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Detail Pengaduan</h5>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                          <p><strong>Isi Pengaduan:</strong><br><?= nl2br(htmlspecialchars($data['isi_laporan'])); ?></p><hr>

                          <?php if ($data['status'] == 'tolak'): ?>
                            <!-- tampilkan alasan penolakan -->
                            <p><strong>Status:</strong> Ditolak</p>
                            <p><strong>Alasan Penolakan:</strong><br>
                              <?= nl2br(htmlspecialchars($data['alasan_penolakan'] ?: '-')); ?>
                            </p>
                          <?php else: ?>
                            
                            <!-- tampilkan tanggapan (jika ada) -->
                            <?php
                              $idp = $data['id_pengaduan'];
                              $q_t = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_pengaduan = '$idp'");
                            ?>
                            <?php if (mysqli_num_rows($q_t)): ?>
                              <?php while ($t = mysqli_fetch_assoc($q_t)): ?>
                                <p><strong>Tanggal Tanggapan:</strong> <?= date('d/m/Y', strtotime($t['tgl_tanggapan'])); ?></p>
                                <p><strong>Tanggapan:</strong><br><?= nl2br(htmlspecialchars($t['tanggapan'])); ?></p>
                                <hr>
                              <?php endwhile; ?>
                            <?php else: ?>
                              <p><em>Belum ada tanggapan.</em></p>
                            <?php endif; ?>
                          <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endwhile; ?>
                </tbody>
              </table>

              <!-- pagination -->
              <div class="d-flex justify-content-between align-items-center mt-3">
                <div>Menampilkan <?= $jumlah_data_saat_ini; ?> dari <?= $total; ?> data</div>
                <?php
                  $params = $_GET; unset($params['page']);
                ?>
                <nav>
                  <ul class="pagination mb-0">
                    <li class="page-item <?= $page<=1?'disabled':''; ?>">
                      <a class="page-link" href="?<?= http_build_query(array_merge($params,['page'=>$page-1])); ?>">Sebelumnya</a>
                    </li>
                    <?php for ($i=1;$i<=$pages;$i++): ?>
                      <li class="page-item <?= $i==$page?'active':''; ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($params,['page'=>$i])); ?>"><?= $i; ?></a>
                      </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page>=$pages?'disabled':''; ?>">
                      <a class="page-link" href="?<?= http_build_query(array_merge($params,['page'=>$page+1])); ?>">Selanjutnya</a>
                    </li>
                  </ul>
                </nav>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="d-sm-flex justify-content-center justify-content-sm-between">
        <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Fitrya Ainun 2025</span>
      </div>
    </footer>
  </div>
</div>

<script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../../assets/js/off-canvas.js"></script>
<script src="../../assets/js/hoverable-collapse.js"></script>
<script src="../../assets/js/misc.js"></script>
</body>
</html>
