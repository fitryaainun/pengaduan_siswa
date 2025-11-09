<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';
if (!isset($_SESSION['nis'])) {
    header("Location: index.php");
    exit();
}

// Tampilkan notifikasi jika ada
if (isset($_SESSION['pesan'])) {
    echo "<script>alert('" . $_SESSION['pesan'] . "');</script>";
    unset($_SESSION['pesan']);
}
$nis = mysqli_real_escape_string($koneksi, $_SESSION['nis']);
$verifikasi = 0;
$tanggapi = 0;
$tolak = 0;
$query = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jumlah FROM pengaduan WHERE nis = '$nis' GROUP BY status");

if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
  while ($row = mysqli_fetch_assoc($query)) {
    switch ($row['status']) {
        case 'proses':
            $verifikasi = (int)$row['jumlah'];
            break;
        case 'selesai':
            $tanggapi = (int)$row['jumlah'];
            break;
        case 'tolak':
            $tolak = (int)$row['jumlah'];
            break;
    }
}

  // Query total pengaduan siswa
  $totalQuery = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE nis='$nis'");
  $totalResult = mysqli_fetch_assoc($totalQuery);
  $total = $totalResult['total'];

  // Query pengaduan dengan status 'proses'
  $prosesQuery = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE nis='$nis' AND status='proses'");
  $prosesResult = mysqli_fetch_assoc($prosesQuery);
  $proses = $prosesResult['total'];

  // Query pengaduan dengan status 'masuk'
  $terkirimQuery = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE nis='$nis' AND status='masuk'");
  $terkirimResult = mysqli_fetch_assoc($terkirimQuery);
  $terkirim = $terkirimResult['total'];

  // Query pengaduan dengan status 'selesai'
  $selesaiQuery = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE nis='$nis' AND status='selesai'");
  $selesaiResult = mysqli_fetch_assoc($selesaiQuery);
  $selesai = $selesaiResult['total'];

  // Hitung persentase penyelesaian pengaduan
  $persen = $total > 0 ? round(($selesai / $total) * 100) : 0;

  // Ambil semua pengaduan berdasarkan status untuk notifikasi
  $hasil = mysqli_query($koneksi, "SELECT status, tgl_pengaduan FROM pengaduan WHERE nis = '$nis' AND status IN ('selesai', 'proses', 'tolak')");
  $notif_list = [];
    while ($row = mysqli_fetch_assoc($hasil)) {
    $tanggal = date('d F Y', strtotime($row['tgl_pengaduan']));
    if ($row['status'] == 'selesai') {
        $notif_list[] = "Pengaduan tgl $tanggal telah ditanggapi";
    } elseif ($row['status'] == 'proses') {
        $notif_list[] = "Pengaduan tgl $tanggal sedang dalam proses verifikasi";
    } elseif ($row['status'] == 'tolak') {
        $notif_list[] = "Pengaduan tgl $tanggal ditolak";
    }
}
$_SESSION['notif_list'] = $notif_list;

  // Ambil pengaduan terakhir (terbaru) siswa
  $data_terakhir = null;
  $lastQuery = mysqli_query($koneksi, "SELECT pengaduan.*, jenis_pengaduan.nama_jenis_pengaduan 
  FROM pengaduan 
  LEFT JOIN jenis_pengaduan ON pengaduan.id_jenis_pengaduan = jenis_pengaduan.id_jenis_pengaduan 
  WHERE nis='$nis' ORDER BY tgl_pengaduan DESC LIMIT 1");
  if (mysqli_num_rows($lastQuery) > 0) {
      $data_terakhir = mysqli_fetch_assoc($lastQuery);
      
  }

    // ---------------- DATA GRAFIK MINGGUAN ------------ //
    // Ambil 6 minggu terakhir (termasuk minggu berjalan)
    $nis = $_SESSION['nis']; // ambil nis siswa login

   $barChartQuery = mysqli_query($koneksi, "
  SELECT 
    WEEK(tgl_pengaduan, 1) AS minggu_ke,
    YEAR(tgl_pengaduan) AS tahun,
    COUNT(*) AS jumlah
  FROM pengaduan
  WHERE nis = '$nis' AND YEAR(tgl_pengaduan) = YEAR(CURDATE())
  GROUP BY tahun, minggu_ke
  ORDER BY tahun, minggu_ke DESC
  LIMIT 6
");

$labelsMingguan = [];
$dataMingguan = [];

while ($row = mysqli_fetch_assoc($barChartQuery)) {
    $tahun = $row['tahun'];
    $mingguKe = str_pad($row['minggu_ke'], 2, '0', STR_PAD_LEFT);

    // Hitung tanggal Senin dari minggu ke-n (ISO-8601)
    $senin = date('d M', strtotime($tahun . "W" . $mingguKe));
    $minggu = date('d M', strtotime($senin . " +6 days"));

    $labelsMingguan[] = "$senin - $minggu";
    $dataMingguan[] = (int)$row['jumlah'];
}
  $labelsMingguan = array_reverse($labelsMingguan);
  $dataMingguan = array_reverse($dataMingguan);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Siswa</title>
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css" />
  <link rel="stylesheet" href="../../assets/css/style.css" />
  <style>

/* === Light Mode Dashboard Cleanup and Final === */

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


 

    /* Angka dan label di kartu */
.card-info h3,
.card-info p {
  color: #2c2c2c !important;
}


    /* Progress card */
 .progress-card {
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
  transition: transform .2s;
  border-left: 5px solid #28a745;
  background-color: #d9d9d9 !important; /* abu muda */
  color: #000000 !important; /* hitam */
  border-radius: 10px;
  padding: 15px 20px;
  margin-bottom: 20px;
}


    /* Accordion tips */
    .accordion-item {
      background-color: #292933;
      border-radius: 8px;
      margin-bottom: 8px;
      color: white;
    }

    .accordion-button {
      background-color: transparent;
      color: white;
    }
    .tips-heading {
      font-size: 1rem;
      font-weight: 600;
    }

    .tips-accordion .accordion-button {
      font-size: 0.95rem;
    }

    .tips-accordion .accordion-body {
      font-size: 0.9rem;
      color: #ccc;
    }

    /* Style kartu */
    .dashboard-cards {
      display: flex;
      gap: 20px;
      flex-wrap: nowrap;
      margin-bottom: 20px;
    }

    .card {
       background-color: #d9d9d9 !important;
      color: white;
      border-radius: 10px;
      padding: 15px 20px;
      flex: 1 1 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
      transition: transform 0.2s;
      cursor: pointer;
      text-decoration: none;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .card-icon {
      font-size: 36px;
    }

    .card-info {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .card-info h3 {
      margin: 0;
      font-size: 1.8rem;
      font-weight: 700;
    }

    .card-info p {
      margin: 0;
      font-size: 0.95rem;
      color: #ddd;
      margin-top: 4px;
      font-weight: 600;
    }

    /* Progress card */
    .progress-card {
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
      transition: transform .2s;
      border-left: 5px solid #28a745;
      background-color: #1f1f2e;
      color: white;
      border-radius: 10px;
      padding: 15px 20px;
      margin-bottom: 20px;
    }
    

    /* Accordion tips */
    .accordion-item {
  background-color: #d9d9d9 !important;
  border-radius: 8px;
  margin-bottom: 8px;
  color: black !important;
}

.accordion-button {
  background-color: transparent;
  color: black !important;
}

.tips-heading {
  font-size: 1rem;
  font-weight: 600;
  color: black !important;
}

    .tips-accordion .accordion-button {
      font-size: 0.95rem;
    }

.tips-accordion .accordion-body {
  font-size: 0.9rem;
  color: black !important;
}
  </style>

  <style>
    #logoutModal {
      z-index: 1050 !important;
    }

    .navbar-toggler {
      z-index: 1100 !important;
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

   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <style>
    .toastify {
      margin-bottom: 12px !important;
    }
    .toastify.on-bottom {
      bottom: 20px !important;
    }
    .notifikasi-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    border-bottom: 1px solid #eee;
}

.ikon.verifikasi { color: green; }
.ikon.tanggapan { color: purple; }
.ikon.tolak { color: red; }

.info .tanggal {
    font-size: 0.85em;
    color: #777;
}

.sidebar,
.sidebar-offcanvas {
  width: 240px !important;
}
</style>
</head>

<body>
  <div class="container-scroller">
    <?php include 'sidebar.php'; ?>
  <div class="container-fluid page-body-wrapper">
    <?php include 'navbar.php'; ?>

<script>
  $(document).ready(function() {
  $('.dropdown-menu').on('click', function(e) {
    e.stopPropagation();
  });
  $('#hapus-semua-notifikasi').on('click', function(e) {
    e.preventDefault();

  $.ajax({
    url: 'hapus_notifikasi.php',
    type: 'POST',
    success: function(response) {
      $('#notifikasi-isi').html('<p class="p-3 mb-0 text-center">Tidak ada notifikasi</p>');
      $('#hapus-container').remove(); // Hapus tombol hapus
    },
    error: function() {
      alert('Gagal menghapus notifikasi. Coba lagi.');
    }
  });
});
});
</script>

  <div class="main-panel">
    <div class="content-wrapper">
      <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
        <br>
          <!-- 4 Kartu pengaduan -->
          <div class="dashboard-cards">
            <a href="daftar_pengaduan.php" class="card">
              <div class="card-info">
                <h3><?= $total ?></h3>
                <p>Total Pengaduan</p>
              </div>
              <span class="mdi mdi-bell-alert card-icon" style="color:#ffc107;"></span>
            </a>

            <a href="daftar_pengaduan.php?status=proses" class="card">
              <div class="card-info">
                <h3><?= $proses ?></h3>
                <p>Pengaduan Diproses</p>
              </div>
              <span class="mdi mdi-progress-clock card-icon" style="color:#17a2b8;"></span>
            </a>

            <a href="daftar_pengaduan.php?status=masuk" class="card">
              <div class="card-info">
                <h3><?= $terkirim ?></h3>
                <p>Pengaduan Terkirim</p>
              </div>
              <span class="mdi mdi-send card-icon" style="color:#fd7e14;"></span>
            </a>

            <a href="daftar_pengaduan.php?status=selesai" class="card">
              <div class="card-info">
                <h3><?= $selesai ?></h3>
                <p>Pengaduan Selesai</p>
              </div>
              <span class="mdi mdi-check-circle-outline card-icon" style="color:#28a745;"></span>
            </a>
          </div>

          <?php
            $belum_selesai        = $total - $selesai;
            $persen_selesai       = $total ? round(($selesai / $total) * 100) : 0;
            $persen_belum_selesai = 100 - $persen_selesai;
          ?>

<!-- Container grid -->
<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; align-items: flex-start;">

  <!-- Grafik -->
<div class="card bg-dark text-white" style="width: 100%; max-width: 450px;">
  <div class="card-body">
    <h5 class="card-title" style="color: black;">Grafik Pengaduan Per Minggu</h5>
    <div style="height: 220px;">
      <canvas id="grafikMingguan" style="height: 100%; width: 100%;"></canvas>
    </div>
  </div>
</div>

<!-- Lanjutkan dalam grid (Tips, Progress, Riwayat) -->
<div style="max-width:600px;width:100%;">
  <h5 class="tips-heading" style="color:#ffc107;margin-bottom:10px">
    <span class="mdi mdi-lightbulb-on-outline" style="vertical-align:middle;margin-right:6px"></span>
    Tips Membuat Pengaduan yang Efektif
  </h5>
  <div class="accordion tips-accordion" id="tipsAccordion">

    <div class="accordion-item" style="background:#292933;border-radius:8px;margin-bottom:8px">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button collapsed" type="button"
            data-toggle="collapse" data-target="#collapseOne"
            aria-expanded="false" aria-controls="collapseOne"
            style="background:transparent;color:#ffc107;border:none;width:100%;text-align:left;padding:1rem;">
          <span class="mdi mdi-format-list-bulleted-square" style="margin-right:10px;"></span>
          Jelaskan masalah secara singkat dan jelas
        </button>
      </h2>
      <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#tipsAccordion">
        <div class="accordion-body text-white" style="padding:1rem;">
          Sertakan informasi penting seperti waktu, tempat, dan kronologi kejadian.
        </div>
      </div>
    </div>

    <div class="accordion-item" style="background:#292933;border-radius:8px;margin-bottom:8px">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button"
            data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="false" aria-controls="collapseTwo"
            style="background:transparent;color:#ffc107;border:none;width:100%;text-align:left;padding:1rem;">
          <span class="mdi mdi-comment-check-outline" style="margin-right:10px;"></span>
          Gunakan bahasa sopan dan mudah dimengerti
        </button>
      </h2>
      <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#tipsAccordion">
        <div class="accordion-body text-white" style="padding:1rem;">
          Hindari kata kasar saat melakukan pengaduan.
        </div>
      </div>
    </div>

    <div class="accordion-item" style="background:#292933;border-radius:8px;margin-bottom:8px">
      <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button"
            data-toggle="collapse" data-target="#collapseThree"
            aria-expanded="false" aria-controls="collapseThree"
            style="background:transparent;color:#ffc107;border:none;width:100%;text-align:left;padding:1rem;">
          <span class="mdi mdi-image-outline" style="margin-right:10px;"></span>
          Lampirkan bukti pendukung (foto, dokumen)
        </button>
      </h2>
      <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#tipsAccordion">
        <div class="accordion-body text-white" style="padding:1rem;">
          Bukti akan memperkuat pengaduan dan mempercepat proses penyelesaian.
        </div>
      </div>
    </div>

    <div class="accordion-item" style="background:#292933;border-radius:8px;margin-bottom:8px">
      <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button"
                data-toggle="collapse" data-target="#collapseFive"
                aria-expanded="false" aria-controls="collapseFive"
                style="background:transparent;color:#ffc107;border:none;width:100%;text-align:left;padding:1rem;">
          <span class="mdi mdi-lightbulb-on" style="margin-right:10px;"></span>
          Sampaikan solusi yang diharapkan
        </button>
      </h2>
      <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#tipsAccordion">
        <div class="accordion-body text-white" style="padding:1rem;">
          Tuliskan harapan solusi secara singkat di kolom isi pengaduan.
        </div>
      </div>
    </div>
  </div>
</div>

  <div style="display: flex; flex-direction: column; gap: 20px; max-width: 400px; width: 100%;">
    <!-- Progress -->
    <div class="progress-card" style="min-width:250px;max-width:300px;width:100%;">
      <h5 class="mb-1">Progress Penyelesaian Pengaduan</h5>
      <p class="mb-2">
        <span class="badge bg-success">Selesai: <?= $selesai ?> (<?= $persen_selesai ?>%)</span>
        <span class="badge bg-danger ms-2">Belum: <?= $belum_selesai ?> (<?= $persen_belum_selesai ?>%)</span>
      </p>

      <div class="progress bg-secondary" style="height:22px">
        <div class="progress-bar bg-success" role="progressbar"
             style="width:<?= $persen_selesai ?>%" aria-valuenow="<?= $persen_selesai ?>"
             aria-valuemin="0" aria-valuemax="100">
          <?= $persen_selesai ?>%
        </div>
        <div class="progress-bar bg-danger" role="progressbar"
             style="width:<?= $persen_belum_selesai ?>%" aria-valuenow="<?= $persen_belum_selesai ?>"
             aria-valuemin="0" aria-valuemax="100">
          <?= $persen_belum_selesai ?>%
        </div>
      </div>
    </div>

    <!-- Riwayat -->
   <div style="background-color: #d9d9d9; border-radius: 10px; padding: 20px; color: black;">
      <h5 style="margin-bottom: 10px;">Riwayat Pengaduan Terakhir</h5>

      <?php if ($data_terakhir) { ?>
          <p><strong>🗓 Tanggal:</strong> <?= date('d M Y', strtotime($data_terakhir['tgl_pengaduan'])) ?></p>
          <p><strong>📁 Jenis:</strong> <?= htmlspecialchars($data_terakhir['nama_jenis_pengaduan']); ?></p>
          <p><strong>📝 Laporan:</strong> <?= htmlspecialchars(substr($data_terakhir['isi_laporan'], 0, 100)); ?>...</p>
          <p><strong>📌 Status:</strong> <?= ucfirst(htmlspecialchars($data_terakhir['status'])) ?></p>
      <?php } else { ?>
          <p>Belum ada pengaduan yang dikirim.</p>
      <?php } ?>
    </div>
  </div>
</div> <!-- /grid container -->

<?php
// Cek isi session sebelum JS dijalankan
echo "<script>console.log('SESSION toast_verifikasi:', " . json_encode($_SESSION['toast_verifikasi'] ?? null) . ");</script>";
echo "<script>console.log('SESSION toast_tanggapan:', " . json_encode($_SESSION['toast_tanggapan'] ?? null) . ");</script>";
echo "<script>console.log('SESSION toast_ditolak:', " . json_encode($_SESSION['toast_ditolak'] ?? null) . ");</script>";
?>

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
  const verifikasi = <?= json_encode($verifikasi) ?>;
  const tanggapi = <?= json_encode($tanggapi) ?>;
  const tolak = <?= json_encode($tolak) ?>;

  function showToastOncePerLogin(key, options) {
    // Cek apakah toast ini sudah ditampilkan di session ini
    if (!sessionStorage.getItem(key)) {
      const toast = Toastify({
        ...options,
        close: true, // Ada tombol X
        callback: function () {
          sessionStorage.setItem(key, "shown"); // Simpan setelah ditutup
        }
      });
      toast.showToast();
    }
  }

  if (tanggapi > 0) {
    showToastOncePerLogin("toast_tanggapi", {
      text: `Ada ${tanggapi} pengaduan yang sudah selesai.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#4caf50",
      duration: 5000
    });
  }

  if (verifikasi > 0) {
    showToastOncePerLogin("toast_verifikasi", {
      text: `Ada ${verifikasi} pengaduan yang sedang diproses.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#2196f3",
      duration: 5000
    });
  }

  if (tolak > 0) {
    showToastOncePerLogin("toast_tolak", {
      text: `Ada ${tolak} pengaduan yang ditolak.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#ff9800",
      duration: 5000
    });
  }
</script>


        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">
              Copyright © Fitrya Ainun 2025
            </span>
          </div>
        </footer>
      </div>
    </div>
  </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="../../assets/js/off-canvas.js"></script>
<script src="../../assets/js/hoverable-collapse.js"></script>
<script src="../../assets/js/misc.js"></script>
<script src="../../assets/js/settings.js"></script>
<script src="../../assets/js/todolist.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('grafikMingguan').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($labelsMingguan) ?>,
      datasets: [{
        label: 'Jumlah Pengaduan',
        data: <?= json_encode($dataMingguan) ?>,
        backgroundColor: [
          'rgba(255, 99, 132, 0.5)',
          'rgba(54, 162, 235, 0.5)',
          'rgba(255, 206, 86, 0.5)',
          'rgba(75, 192, 192, 0.5)',
          'rgba(153, 102, 255, 0.5)',
          'rgba(255, 159, 64, 0.5)'
        ],
        borderColor: [
          'rgba(255,99,132,1)',
          'rgba(54,162,235,1)',
          'rgba(255,206,86,1)',
          'rgba(75,192,192,1)',
          'rgba(153,102,255,1)',
          'rgba(255,159,64,1)'
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: {
          ticks: { color: 'black' },
          grid: { color: 'rgba(0,0,0,0.1)' }
        },
        y: {
          beginAtZero: true,
          ticks: { color: 'black', stepSize: 1 },
          grid: { color: 'rgba(0,0,0,0.1)' }
        }
      },
      plugins: {
        legend: {
          labels: {
            color: 'black'
          }
        }
      }
    }
  });
</script>



<!-- jQuery dan Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Fix modal backdrop nyangkut -->
<script>
  $('#logoutModal').on('hidden.bs.modal', function () {
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
  });
</script>

</body>
</html>
