<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    die('Anda belum login sebagai admin.');
}
require_once '../pages/samples/koneksi.php';

$tahun_options = range(2021, 2025);
// Hitung total pengaduan, pengaduan masuk, jumlah guru BK, dan jumlah siswa
$total = 0;
$belum = 0;
$guru  = 0;
$siswa = 0;

$proses  = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM pengaduan WHERE status = 'proses'"));
$tolak   = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM pengaduan WHERE status = 'tolak'"));
$selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM pengaduan WHERE status = 'selesai'"));


if ($koneksi) {
    $total = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM pengaduan"));
    $belum = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM pengaduan WHERE status = 'masuk'"));
    $guru  = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_petugas FROM petugas WHERE level = 'gurubk'"));
    $siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT nis FROM siswa"));
}

/*                        DATA GRAFIK PENGADUAN PER BULAN                     */
$tahun_terpilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$labels = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];
$data = array_fill(0, 12, 0);

$query = mysqli_query($koneksi, "
  SELECT MONTH(tgl_pengaduan) AS bulan, COUNT(*) AS jumlah
  FROM pengaduan
  WHERE YEAR(tgl_pengaduan) = $tahun_terpilih
  GROUP BY MONTH(tgl_pengaduan)
");

while ($row = mysqli_fetch_assoc($query)) {
  $index = (int)$row['bulan'] - 1;
  $data[$index] = (int)$row['jumlah'];
}
$ada_data = array_sum($data) > 0;
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>WEB-ADMIN</title>

    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css" />
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css" />

    <link rel="stylesheet" href="../assets/css/style.css" />

    <style>
      .nav .nav-item .nav-link.active-sub {
        background-color: #2c7be5 !important;
        color: #fff !important;
        border-radius: 5px;
      }

      .card-counter-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 20px;
        margin-bottom: 10px;
      }

      .dashboard-card {
        background-color: #d9d9d9 !important;
        color: #2c2c2c;
        border-radius: 10px;
        padding: 15px 20px;
        min-width: 220px;
        flex: 1 1 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
        transition: transform 0.2s ease-in-out;
      }
      .dashboard-card:hover {
        transform: scale(1.03);
      }
      .card-icon {
        font-size: 34px;
      }
      .card-info h3 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 700;
      }
      .card-info p {
        margin: 0;
        font-size: 0.95rem;
        color: #2c2c2c;
        margin-top: 4px;
        font-weight: 600;
      }
      .card-link {
        text-decoration: none;
        flex: 1;
      }

    .grafik-wrapper {
        margin-top: 30px;
        max-width: 730px;
        margin-left: 0;
        margin-right: 0;
      }

      .grafik-card {
        background-color: #d9d9d9 !important;
        color: #2c2c2c;
        border-radius: 10px;
        padding: 20px;
        height: auto;
        min-height: 330px;
        overflow: hidden;
      }

      #grafikBulanan {
  width: 100% !important;
  height: 400px !important;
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
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <?php include 'sidebar.php'; ?>
      <div class="container-fluid page-body-wrapper">
        <?php include 'navbar.php'; ?>
        <div class="main-panel">
          <div class="content-wrapper">
            <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>

            <!-- ----------------------- CARDS ----------------------- -->
            <div class="card-counter-wrapper">
              <a href="daftar_pengaduan.php" class="card-link">
                <div class="dashboard-card" style="border-left: 5px solid #ffc107">
                  <div class="card-info">
                    <h3><?php echo $total; ?></h3>
                    <p>Total Pengaduan</p>
                  </div>
                  <span class="mdi mdi-bell-alert card-icon" style="color: #ffc107"></span>
                </div>
              </a>

              <a href="daftar_pengaduan.php?status=masuk" class="card-link">
                <div class="dashboard-card" style="border-left: 5px solid #fd7e14">
                  <div class="card-info">
                    <h3><?php echo $belum; ?></h3>
                    <p>Belum Ditangani</p>
                  </div>
                  <span class="mdi mdi-progress-alert card-icon" style="color: #fd7e14"></span>
                </div>
              </a>

              <a href="lihat_guru.php" class="card-link">
                <div class="dashboard-card" style="border-left: 5px solid #17a2b8">
                  <div class="card-info">
                    <h3><?php echo $guru; ?></h3>
                    <p>Jumlah Guru BK</p>
                  </div>
                  <span class="mdi mdi-account-tie card-icon" style="color: #17a2b8"></span>
                </div>
              </a>

              <a href="data_siswa.php" class="card-link">
                <div class="dashboard-card" style="border-left: 5px solid #28a745">
                  <div class="card-info">
                    <h3><?php echo $siswa; ?></h3>
                    <p>Jumlah Siswa</p>
                  </div>
                  <span class="mdi mdi-account-group card-icon" style="color: #28a745"></span>
                </div>
              </a>
            </div>

            <!-- ==================== GRAFIK PENGADUAN PER BULAN ==================== -->
          <div class="row">
  <div class="col-md-8 d-flex align-items-stretch">
    <div class="grafik-card w-100" style="height: 500px; margin-top: 30px;">
      <h5 class="mb-3">Jumlah Pengaduan per Bulan</h5>
      <canvas id="grafikBulanan" style="height: 100% !important;"></canvas>
    </div>
  </div>

  <!-- Grafik Pie -->
  <div class="col-md-4 d-flex align-items-stretch">
    <div class="grafik-wrapper w-100" style="margin-left: -15px;">
      <div class="grafik-card h-100">
        <h5 class="mb-3">Progress Penyelesaian</h5>
        <canvas id="progressPie"></canvas>
      </div>
    </div>
  </div>
</div>
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted d-block text-center text-sm-left d-sm-inline-block"
                >Copyright © Fitrya Ainun 2025</span>
            </div>
          </footer>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/hoverable-collapse.js"></script>
    <script src="../assets/js/misc.js"></script>
    <script src="../assets/js/settings.js"></script>
    <script src="../assets/js/todolist.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      $(document).ready(function () {
        var currentFile = window.location.pathname.split("/").pop().split("?")[0];

        $(".sidebar .nav a.nav-link").each(function () {
          var href = $(this).attr("href").split("?")[0];

          if (href === currentFile) {
            $(this).closest(".nav-item").addClass("active");

            var collapseParent = $(this).closest(".collapse");
            if (collapseParent.length) {
              collapseParent.addClass("show");
              collapseParent.closest(".nav-item").find('[data-toggle="collapse"]').attr("aria-expanded", "true");
            }
          }
        });
      });
    </script>

    <!-- --------------------------- CHART SCRIPT ---------------------------- -->
  <script>
  const canvas = document.getElementById('grafikBulanan');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
          label: 'Jumlah Pengaduan Tahun <?= $tahun_terpilih ?>',
          data: <?= json_encode($data) ?>,
          borderColor: '#004085', // Biru tua (border garis grafik)
          backgroundColor: 'rgba(0, 64, 133, 0.6)', // Biru tua dengan sedikit transparansi
          tension: 0.3,
          fill: true,
          pointBackgroundColor: '#004085' // Warna titik pada grafik
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
          padding: {
            top: 30 // ✅ 
          }
        },
        scales: {
          x: {
            ticks: {
              color: '#000',  // Ubah warna teks X-axis menjadi hitam
              maxRotation: 45,
              minRotation: 45
            },
            grid: { color: '#444' }
          },
          y: {
            beginAtZero: true,
            ticks: { precision: 0, color: '#000' },  // Ubah warna teks Y-axis menjadi hitam
            grid: { color: '#444' }
          }
        },
        plugins: {
          legend: {
            labels: { color: '#000' }  // Ubah warna teks legend menjadi hitam
          }
        }
      }
    }); //
  }

  document.querySelector('.sidebar-brand-wrapper').addEventListener('click', () => console.log('Brand clicked'));
</script>


  <script>
  const pieCtx = document.getElementById('progressPie');
  if (pieCtx) {
    const total = <?= $total ?>;
    const dataPie = [<?= $belum ?>, <?= $proses ?>, <?= $tolak ?>, <?= $selesai ?>];
    const labelsPie = ['Belum Ditangani', 'Proses', 'Ditolak', 'Selesai'];

    new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: labelsPie,
        datasets: [{
          data: dataPie,
          backgroundColor: [
            'rgba(255, 105, 180, 0.8)',   // Warna pink cerah (Belum Ditangani)
            'rgba(255, 255, 102, 0.8)',   // Warna kuning cerah (Proses)
            'rgba(153, 153, 153, 0.8)',   // Warna abu-abu cerah (Ditolak)
            'rgba(222, 184, 135, 0.8)'    // Warna coklat susu (Selesai)
          ],
          borderColor: [
            'rgb(255, 105, 180)',        // Border pink cerah
            'rgb(255, 255, 102)',        // Border kuning cerah
            'rgb(153, 153, 153)',        // Border abu-abu cerah
            'rgb(222, 184, 135)'         // Border coklat susu
          ],
          borderWidth: 1
        }]
      },
      options: {
        plugins: {
          legend: {
            labels: {
              color: 'black'  // Warna teks legend hitam
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                const label = context.label || '';
                const value = context.raw;
                const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                return `${label}: ${percent}% (${value})`;
              }
            }
          },
          datalabels: {
            color: 'black',  // Warna teks persentase hitam
            font: {
              weight: 'bold',
              size: 14
            },
            formatter: function(value, context) {
              const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
              return percent + '%';
            }
          }
        }
      },
      plugins: [ChartDataLabels] 
    });
  }
</script>

  </body>
</html>
