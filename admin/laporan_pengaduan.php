<?php
session_start();

if (!isset($_SESSION['nama'])) {
  die("Anda Belum Login");
}

include '../pages/samples/koneksi.php';


$bulan  = isset($_GET['bulan'])  ? $_GET['bulan']  : '';
$tahun  = isset($_GET['tahun'])  ? $_GET['tahun']  : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$tampilkan = isset($_GET['filter']) && $bulan && $tahun && $status !== '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Laporan Pengaduan</title>

  <!-- vendor & template css -->
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/images/favicon.png"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- CSS print & tampilan -->
  <style>
  .print-only { display: none; }

 @media print {
  /* Paksa semua teks di dalam tabel hitam */
  table, th, td {
    color: #000 !important;
    border: 1px solid #000 !important;
  }

  /* Header tabel */
  thead th {
    background-color: #f2f2f2 !important;
    color: #000 !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  tbody td {
    color: #000 !important;
  }

  h3, h4, h6, p, strong {
    color: #000 !important;
  }

  body {
    background: #fff !important;
    color: #000 !important;
  }
}@media print {
  /* SEMBUNYIKAN ELEMEN SAAT PRINT */
  .sidebar, .navbar, .footer,
  .no-print, .btn, .form-control,
  .form-group, .form-inline {
    display: none !important;
  }

  /* CETAK HANYA YANG DIPERLUKAN */
  .print-only {
    display: block !important;
  }

  body {
    margin: 0;
    background: #fff !important;
    color: #000 !important;
  }

  .main-panel, .content-wrapper, .card-body {
    margin: 0;
    padding: 0;
    width: 100%;
  }

  table, th, td {
    border: 1px solid #000 !important;
    color: #000 !important;
  }

  thead {
    display: table-header-group !important;
  }

  th {
    background-color: #f2f2f2 !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }
}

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

.sidebar.sidebar-offcanvas {
    background-color: #d9d9d9 !important;
  }
  .card {
    background-color: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important; /* Tambahan garis hitam */
  }

  @media print {
  table {
    table-layout: fixed !important;
    width: 100% !important;
    word-wrap: break-word !important;
  }

  th, td {
    word-break: break-word !important;
    font-size: 11px !important; /* perkecil agar muat semua */
    padding: 6px 4px !important;
  }
}
@media print {
  body {
    font-size: 11px !important;
  }

  th, td {
    font-size: 10px !important;
  }
}
table {
  table-layout: fixed; /* Paksa tiap kolom ukuran tetap */
  width: 100%;
}

th, td {
  word-wrap: break-word;
  word-break: break-word;  /* Bungkus teks yang panjang */
  white-space: normal !important;
  font-size: 10px; /* Sesuaikan ukuran agar muat semua */
  padding: 4px;
  vertical-align: top;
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

            <!-- Header laporan khusus cetak -->
            <div class="print-only text-center mb-4">
              <h3 style="text-align:center;">LAPORAN PENGADUAN SISWA</h3>
              <h4 style="text-align:center;">SMK MANDIRI 01 PANONGAN</h4>
              <p style="text-align:center;">Kabupaten Tangerang<br>JJl. Raya Serdang Kulon Korelet No.1, Serdang Kulon, Kec. Panongan, Kabupaten Tangerang, Banten 15710</p>
              <hr style="border: 1px solid #000;">
            </div>

            <!-- judul selalu tampil -->
            <h4 class="card-title text-center">Laporan Pengaduan</h4>

            <!-- filter (disembunyikan ketika print) -->
            <p style="color: black;">Pilih filter laporan</p>
            <form method="GET" class="form-inline mb-3 no-print">
              <!-- bulan -->
              <select name="bulan" class="form-control mr-2" required>
                <option value="">Bulan</option>
                <?php
                  for ($m = 1; $m <= 12; $m++) {
                    $bln = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $sel = ($bulan == $bln) ? 'selected' : '';
                    echo "<option value='$bln' $sel>" . date('F', mktime(0,0,0,$m,10)) . "</option>";
                  }
                ?>
              </select>

              <!-- tahun -->
              <select name="tahun" class="form-control mr-2" required>
                <option value="">Tahun</option>
                <?php
                  $now = date('Y');
                  for ($y = $now; $y >= 2020; $y--) {
                    $sel = ($tahun == $y) ? 'selected' : '';
                    echo "<option value='$y' $sel>$y</option>";
                  }
                ?>
              </select>

              <!-- status -->
              <select name="status" class="form-control mr-2" required>
                <option value="all" <?= $status=='all'?'selected':''; ?>>Semua</option>
                <?php
                  foreach (['masuk','proses','selesai','tolak'] as $s) {
                    $sel = ($status == $s) ? 'selected' : '';
                    echo "<option value='$s' $sel>".ucfirst($s)."</option>";
                  }
                ?>
              </select>

              <button type="submit" name="filter" class="btn btn-primary mr-2">Cari</button>
              <a href="laporan_pengaduan.php" class="btn btn-dark">Refresh</a>
            </form>

            <?php if ($tampilkan): ?>
              <div class="mb-3 print-only">
  <strong>Periode:</strong> <?= date('F', mktime(0, 0, 0, $bulan, 10)) . ' ' . $tahun; ?><br>
  <strong>Status:</strong> <?= ucfirst($status); ?>
</div>

              <!-- tombol cetak -->
              <div class="mb-3 no-print">
                <button id="btnCetak" class="btn btn-success">Cetak</button>
              </div>

              <?php
                $query = mysqli_query($koneksi, "
                  SELECT p.*, 
                        jp.nama_jenis_pengaduan, 
                        s.nama AS nama_siswa,
                        t.tanggapan,
                        t.tgl_tanggapan
                  FROM pengaduan p
                  LEFT JOIN jenis_pengaduan jp ON p.id_jenis_pengaduan = jp.id_jenis_pengaduan
                  LEFT JOIN siswa s ON p.nis = s.nis
                  LEFT JOIN tanggapan t ON p.id_pengaduan = t.id_pengaduan
                  WHERE DATE_FORMAT(p.tgl_pengaduan,'%m') = '$bulan'
                    AND DATE_FORMAT(p.tgl_pengaduan,'%Y') = '$tahun'
                    ".($status!='all' ? "AND p.status='$status'" : '')."
                  ORDER BY p.tgl_pengaduan DESC
                ");
              ?>

              <div class="table-responsive" style="overflow-x: auto;">
                <table class="table" border="1" cellpadding="6" cellspacing="0" style="width: 100%; table-layout: fixed; word-wrap: break-word;">
                  <thead>
                    <tr>
                      <th>Tanggal</th>
                      <th>Nama</th>
                      <th>Jenis Pengaduan</th>
                      <th>Isi Laporan</th>
                      <th>Status</th>
                      <th>Tgl Tanggapan</th>
                      <th>Tanggapan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                      <tr>
                        <td><?= $data['tgl_pengaduan']; ?></td>
                        <td><?= htmlspecialchars($data['nama_siswa'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($data['nama_jenis_pengaduan'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($data['isi_laporan']); ?></td>
                        <td><?= ucfirst($data['status']); ?></td>
                        <td><?= $data['tgl_tanggapan'] ?? '-'; ?></td>
                        <td><?= htmlspecialchars($data['tanggapan'] ?? '-'); ?></td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>

                <!-- Tanda tangan hanya saat print -->
<div class="print-only" style="width:100%; margin-top: 50px;">
  <div style="width: 300px; float: right; text-align: center;">
    <p>Panongan, <?= date('d/m/Y'); ?></p>
    <p>Petugas,</p><br><br><br>
    <p><u><?= $_SESSION['nama']; ?></u></p>
  </div>
</div>

            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('btnCetak')?.addEventListener('click', () => window.print());
</script>
<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/misc.js"></script>
</body>
</html>
