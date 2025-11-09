<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'kepsek') {
    die('Anda belum login sebagai kepsek.');
}
include '../pages/samples/koneksi.php';

// Ambil total pengaduan selesai dan belum selesai
$query_total_pengaduan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan");
$total_pengaduan_all = mysqli_fetch_assoc($query_total_pengaduan)['total'];

$query_pengaduan_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as selesai FROM pengaduan WHERE status = 'selesai'");
$pengaduan_selesai_pie = mysqli_fetch_assoc($query_pengaduan_selesai)['selesai'];

$pengaduan_belum = $total_pengaduan_all - $pengaduan_selesai_pie;


$data_kategori = [];
$jumlah_kategori = [];

$query_kategori = mysqli_query($koneksi, "SELECT jp.nama_jenis_pengaduan, COUNT(p.id_pengaduan) AS jumlah 
    FROM jenis_pengaduan jp 
    LEFT JOIN pengaduan p ON p.id_jenis_pengaduan = jp.id_jenis_pengaduan 
    GROUP BY jp.id_jenis_pengaduan");


while ($row = mysqli_fetch_assoc($query_kategori)) {
    $data_kategori[] = $row['nama_jenis_pengaduan'];
    $jumlah_kategori[] = $row['jumlah'];
}

$tahunDipilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Ambil daftar tahun unik dari pengaduan
$tahunSaatIni = date('Y');
$tahunDipilih = isset($_GET['tahun']) ? $_GET['tahun'] : $tahunSaatIni;

// Buat array tahun dari 2021 sampai tahun saat ini
$tahunTersedia = range(2021, $tahunSaatIni);


// Ambil jumlah pengaduan per bulan untuk tahun yang dipilih
$dataBulan = array_fill(1, 12, 0);
$query_data = mysqli_query($koneksi, "SELECT MONTH(tgl_pengaduan) AS bulan, COUNT(*) AS jumlah 
                                   FROM pengaduan 
                                   WHERE YEAR(tgl_pengaduan) = '$tahunDipilih' 
                                   GROUP BY MONTH(tgl_pengaduan)");
while ($row = mysqli_fetch_assoc($query_data)) {
    $dataBulan[(int)$row['bulan']] = (int)$row['jumlah'];
}

// Ubah ke format array JavaScript
$dataGrafik = array_values($dataBulan);



// Total Pengaduan
$query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan");
$total_pengaduan = mysqli_fetch_assoc($query_total)['total'];

// Pengaduan Selesai
$query_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as selesai FROM pengaduan WHERE status = 'selesai'");
$pengaduan_selesai = mysqli_fetch_assoc($query_selesai)['selesai'];

// Pengaduan Dalam Proses
$query_proses = mysqli_query($koneksi, "SELECT COUNT(*) as proses FROM pengaduan WHERE status = 'proses'");
$pengaduan_proses = mysqli_fetch_assoc($query_proses)['proses'];

// Pengaduan Ditolak
$result_tolak = mysqli_query($koneksi, "SELECT COUNT(*) AS tolak FROM pengaduan WHERE LOWER(TRIM(status)) = 'tolak'");
$pengaduan_tolak = mysqli_fetch_assoc($result_tolak)['tolak'];

// Jumlah Guru BK
$query_guru = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM petugas WHERE level = 'gurubk'");
$jumlah_guru = mysqli_fetch_assoc($query_guru)['total'];

// Jumlah Siswa
$query_siswa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa");
$jumlah_siswa = mysqli_fetch_assoc($query_siswa)['total'];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WEB-KEPSEK</title>
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
      .nav .nav-item .nav-link.active-sub {
        background-color: #2c7be5 !important;
        color: #fff !important;
        border-radius: 5px;
      }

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
  background-color: #ffffff !important;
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

.sidebar.sidebar-offcanvas {
    background-color: #d9d9d9 !important;
  }
    </style>
  </head>

  <body>
    <div class="container-scroller">
       <?php include 'sidebar.php'; ?>
      <div class="container-fluid page-body-wrapper">
        <?php include 'navbar.php'; ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const pengaduanMenu = document.getElementById("pengaduanMenu");
    const uiBasic = document.getElementById("ui-basic");

    // Cek URL untuk buka submenu saat reload
    const currentURL = window.location.href;
    if (currentURL.includes("tambah_pengaduan") || currentURL.includes("daftar_pengaduan")) {
      uiBasic.classList.add("show");
      pengaduanMenu.setAttribute("aria-expanded", "true");
    }

    // Toggle collapse manual saat panah diklik
    pengaduanMenu.addEventListener("click", function (e) {
      e.preventDefault(); // supaya tidak lompat/scroll ke atas
      if (uiBasic.classList.contains("show")) {
        uiBasic.classList.remove("show");
        pengaduanMenu.setAttribute("aria-expanded", "false");
      } else {
        uiBasic.classList.add("show");
        pengaduanMenu.setAttribute("aria-expanded", "true");
      }
      
    });
  });
</script>

<div class="main-panel">
  <div class="content-wrapper">
    <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
      <div class="row mt-4">
        <!-- Total Pengaduan -->
        <div class="col-md-2 grid-margin stretch-card">
          <div class="card" style="background-color: #d9d9d9 !important; border-bottom: 4px solid #fbbc05;">
            <div class="card-body text-black">
              <div class="d-flex justify-content-between align-items-center">
                <i class="mdi mdi-alert-circle-outline mdi-36px text-warning"></i>
                <div class="text-end">
                  <h3 class="mb-0"><?= $total_pengaduan ?></h3>
                  <p class="mb-0">Total Pengaduan</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pengaduan Selesai -->
        <div class="col-md-2 grid-margin stretch-card">
          <div class="card" style="background-color: #d9d9d9 !important; border-bottom: 4px solid #00e676;">
            <div class="card-body text-black">
              <div class="d-flex justify-content-between align-items-center">
                <i class="mdi mdi-check-circle-outline mdi-36px text-success"></i>
                <div class="text-end">
                  <h3 class="mb-0"><?= $pengaduan_selesai ?></h3>
                  <p class="mb-0">Pengaduan Selesai</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Proses -->
        <div class="col-md-2 grid-margin stretch-card">
          <div class="card" style="background-color: #d9d9d9 !important; border-bottom: 4px solid #7e57c2;">
            <div class="card-body text-black">
              <div class="d-flex justify-content-between align-items-center">
                <i class="mdi mdi-timer-sand mdi-36px text-info"></i>
                <div class="text-end">
                  <h3 class="mb-0"><?= $pengaduan_proses ?></h3>
                  <p class="mb-0">Proses</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pengaduan Ditolak -->
      <div class="col-md-2 grid-margin stretch-card">
        <div class="card" style="background-color: #d9d9d9 !important; border-bottom: 4px solid #ff5252;">
          <div class="card-body text-black">
            <div class="d-flex justify-content-between align-items-center">
              <i class="mdi mdi-close-circle-outline mdi-36px text-danger"></i>
              <div class="text-end">
                <h3 class="mb-0"><?= $pengaduan_tolak ?></h3>
                <p class="mb-0">Ditolak</p>
              </div>
            </div>
          </div>
        </div>
      </div>

        <!-- Jumlah Guru BK -->
      <div class="col-md-2 grid-margin stretch-card">
        <div class="card" style="background-color: #d9d9d9 !important;; border-bottom: 4px solid #2196f3;">
          <div class="card-body text-black">
            <div class="d-flex justify-content-between align-items-center">
              <i class="mdi mdi-account-tie mdi-36px text-info"></i>
              <div class="text-end">
                <h3 class="mb-0"><?= $jumlah_guru ?></h3>
                <p class="mb-0">Jumlah Guru BK</p>
              </div>
            </div>
          </div>
        </div>
      </div>

        <!-- Jumlah Siswa -->
        <div class="col-md-2 grid-margin stretch-card">
          <div class="card" style="background-color: #d9d9d9 !important; border-bottom: 4px solid #ffffff;">
            <div class="card-body text-black">
              <div class="d-flex justify-content-between align-items-center">
                <i class="mdi mdi-account-group-outline mdi-36px text-light"></i>
                <div class="text-end">
                  <h3 class="mb-0"><?= $jumlah_siswa ?></h3>
                  <p class="mb-0">Jumlah Siswa</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<div class="row mt-4">
  <!-- Kolom Kiri: Grafik Kategori -->
  <div class="col-md-6">
    <div class="card h-100" style="background-color: #d9d9d9 !important;">
      <div class="card-body">
        <h4 class="text-black">Grafik Kategori Pengaduan</h4>
        <canvas id="kategoriChart" class="grafik-sedang"></canvas>

      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Pie Chart + Grafik Bulanan -->
  <div class="col-md-6 d-flex flex-column">
    <!-- Pie Chart -->
    <div class="card mb-3 flex-fill" style="background-color: #d9d9d9 !important;">
      <div class="card-body" style="height: 280px;">
        <h4 class="text-black">Progress Penyelesaian</h4>
        <div style="position: relative; height: 200px;">
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Grafik Pengaduan Per Bulan -->
    <div class="card flex-fill" style="background-color: #d9d9d9 !important;">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="text-black mb-0">Jumlah Pengaduan per Bulan</h4>
          <form method="get">
            <label for="tahun" class="text-blaack me-2">Pilih Tahun:</label>
            <select name="tahun" class="form-select" onchange="this.form.submit()" style="width: 150px;">
              <?php foreach (array_reverse($tahunTersedia) as $tahun) : ?>
                <option value="<?= $tahun ?>" <?= ($tahun == $tahunDipilih) ? 'selected' : '' ?>>
                  <?= $tahun ?>
                </option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
        <canvas id="grafikLine" height="180"></canvas>
        <div id="noDataText" class="text-black text-center mt-3" style="display: none;">
          Tidak ada pengaduan pada tahun <?= htmlspecialchars($tahunDipilih) ?>.
        </div>
      </div>
    </div>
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
  </div>
    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/hoverable-collapse.js"></script>
    <script src="../assets/js/misc.js"></script>
    <script src="../assets/js/settings.js"></script>
    <script src="../assets/js/todolist.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

<script>
 // ------------ PIE CHART ------------
const ctxPie = document.getElementById('pieChart').getContext('2d');

const pieChart = new Chart(ctxPie, {
  type: 'pie',
  data: {
    labels: ['Belum Ditangani', 'Sudah Selesai'],
    datasets: [{
      data: [<?= $pengaduan_belum ?>, <?= $pengaduan_selesai_pie ?>],
      backgroundColor: ['#ff4d79', '#00e676'], // warna solid
      borderColor: ['#ffffff', '#ffffff'],     // putih agar terlihat jelas
      borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          color: '#000',
          font: { size: 12 }
        }
      },
      datalabels: {
        color: '#000',
        font: { weight: 'bold', size: 14 },
        formatter: (value, context) => {
          const total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
          const percentage = ((value / total) * 100).toFixed(1) + '%';
          return percentage;
        }
      }
    }
  },
  plugins: [ChartDataLabels]
});




  // ---------- GRAFIK KATEGORI ----------
  const ctxKategori = document.getElementById('kategoriChart').getContext('2d');

  const warnaTransparan = [
    'rgba(255, 99, 132, 0.4)',
    'rgba(54, 162, 235, 0.4)',
    'rgba(255, 206, 86, 0.4)',
    'rgba(75, 192, 192, 0.4)',
    'rgba(153, 102, 255, 0.4)',
    'rgba(255, 159, 64, 0.4)',
    'rgba(199, 199, 199, 0.4)'
  ];

  const warnaBorder = [
    'rgba(255, 99, 132, 1)',
    'rgba(54, 162, 235, 1)',
    'rgba(255, 206, 86, 1)',
    'rgba(75, 192, 192, 1)',
    'rgba(153, 102, 255, 1)',
    'rgba(255, 159, 64, 1)',
    'rgba(199, 199, 199, 1)'
  ];

  const jumlahKategori = <?= count($jumlah_kategori) ?>;

  const kategoriChart = new Chart(ctxKategori, {
    type: 'bar',
    data: {
      labels: <?= json_encode($data_kategori) ?>,
      datasets: [{
        label: 'Jumlah Pengaduan',
        data: <?= json_encode($jumlah_kategori) ?>,
        backgroundColor: warnaTransparan.slice(0, jumlahKategori),
        borderColor: warnaBorder.slice(0, jumlahKategori),
        borderWidth: 2,
        borderRadius: 5
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: '#000' },
          grid: { color: 'rgba(0,0,0,0.1)' } 
        },
        x: {
          ticks: { color: '#000' },
          grid: { display: false }
        }
      },
      plugins: {
        legend: {
          labels: { color: '#000' }
        }
      }
    }
  });

  // ---------- GRAFIK PER BULAN ----------
const dataGrafik = <?= json_encode($dataGrafik) ?>;
const ctx = document.getElementById("grafikLine").getContext("2d");

if (dataGrafik.every(val => val === 0)) {
  document.getElementById("grafikLine").style.display = "none";
  document.getElementById("noDataText").style.display = "block";
} else {
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['January', 'February', 'March', 'April', 'May', 'June',
               'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [{
        label: 'Jumlah Pengaduan Tahun <?= $tahunDipilih ?>',
        data: dataGrafik,
        borderColor: '#8B4513',                     // garis coklat tua
        backgroundColor: 'rgba(139, 69, 19, 0.6)',  // fill area coklat transparan
        borderWidth: 3,
        pointBackgroundColor: '#8B4513',            // titik-titik data coklat
        pointBorderColor: '#000',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      plugins: {
        legend: { labels: { color: '#000' } },
      },
      scales: {
        x: { ticks: { color: '#000' }, grid: { color: '#444' } },
        y: { ticks: { color: '#000' }, grid: { color: '#444' } }
      }
    }
  });
}

</script>


  </body>
</html>