<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'gurubk') {
  header('Location: ../pages/samples/index2.php');
  exit;
}

include_once '../pages/samples/koneksi.php';
if (!isset($_SESSION['last_reminder_time'])) {
    $_SESSION['last_reminder_time'] = '1970-01-01 00:00:00'; 
}

// Ambil notif dari DB jika session kosong
if (!isset($_SESSION['notif_list'])) {
    $query = "
        (SELECT id_pengaduan, tgl_pengaduan, 'verifikasi' AS jenis FROM pengaduan WHERE status = 'proses')
        UNION
        (SELECT id_pengaduan, tgl_pengaduan, 'tolak' AS jenis FROM pengaduan WHERE status = 'tolak')
        UNION
        (SELECT id_pengaduan, tgl_pengaduan, 'tanggapan' AS jenis FROM pengaduan WHERE status = 'selesai')
        ORDER BY tgl_pengaduan DESC
        LIMIT 10
    ";
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $_SESSION['notif_list'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $_SESSION['notif_list'] = [];
    }
}


$result_masuk = mysqli_query($koneksi, "
    SELECT id_pengaduan 
    FROM pengaduan 
    WHERE status = 'masuk' 
    ORDER BY id_pengaduan DESC 
    LIMIT 1
");
$data_masuk_id = mysqli_fetch_assoc($result_masuk);

if ($data_masuk_id) {
    $id_masuk = $data_masuk_id['id_pengaduan'];

    if (!isset($_SESSION['pengaduan_baru_toast_shown']) || $_SESSION['pengaduan_baru_toast_shown'] != $id_masuk) {
        $_SESSION['show_pengaduan_baru_toast'] = true;
        $_SESSION['id_pengaduan_baru'] = $id_masuk;
        $_SESSION['pengaduan_baru_toast_shown'] = $id_masuk; 
    } else {
        $_SESSION['show_pengaduan_baru_toast'] = false;
    }
} else {
    $_SESSION['show_pengaduan_baru_toast'] = false;
}
$id_petugas = $_SESSION['id_petugas']; 

// Ambil data petugas yang login
$petugas_query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id_petugas' AND level='gurubk'");
$data_petugas = mysqli_fetch_assoc($petugas_query);

$nama_petugas = $data_petugas['nama_petugas'];
$username = $data_petugas['username'];
$telp = $data_petugas['telp'];

// Query log aktivitas guru BK
$query_log = mysqli_query($koneksi, "
  SELECT log_aktivitas.*, petugas.nama_petugas AS nama
  FROM log_aktivitas 
  JOIN petugas ON log_aktivitas.id_petugas = petugas.id_petugas 
  WHERE petugas.level = 'gurubk' 
  ORDER BY log_aktivitas.waktu DESC 
  LIMIT 20
");

// Query kategori pengaduan
$kategori_query = mysqli_query($koneksi, "
    SELECT jp.nama_jenis_pengaduan AS jenis_pengaduan, COUNT(*) as jumlah 
    FROM pengaduan p
    JOIN jenis_pengaduan jp ON p.id_jenis_pengaduan = jp.id_jenis_pengaduan
    GROUP BY p.id_jenis_pengaduan
");

$data_kategori = [];
while ($row = mysqli_fetch_assoc($kategori_query)) {
    $data_kategori[] = $row;
}

// Hitung jumlah pengaduan per status
$pengaduan_masuk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='masuk'"));
$pengaduan_proses = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='proses'"));
$pengaduan_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='selesai'"));

// Cek jumlah pengaduan per status
$query_selesai = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_selesai FROM pengaduan WHERE status = 'selesai'");
$data_selesai = mysqli_fetch_assoc($query_selesai);

$query_proses = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_proses FROM pengaduan WHERE status = 'proses'");
$data_proses = mysqli_fetch_assoc($query_proses);

$query_tolak = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_tolak FROM pengaduan WHERE status = 'tolak'");
$data_tolak = mysqli_fetch_assoc($query_tolak);

$query_masuk = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_masuk FROM pengaduan WHERE status = 'masuk'");
$data_masuk = mysqli_fetch_assoc($query_masuk);

// Ambil pengaduan terbaru yang status-nya 'proses', 'selesai', atau 'tolak', dalam 2 menit terakhir
$query_last_pengaduan = mysqli_query($koneksi, "
    SELECT p.nis, j.nama_jenis_pengaduan AS jenis_pengaduan, p.status, p.tgl_pengaduan AS tgl_update
    FROM pengaduan p
    JOIN jenis_pengaduan j ON p.id_jenis_pengaduan = j.id_jenis_pengaduan
    WHERE p.status IN ('proses', 'selesai', 'tolak')
    AND p.tgl_pengaduan >= NOW() - INTERVAL 2 MINUTE
    ORDER BY p.tgl_pengaduan DESC
    LIMIT 1
");
$data_last_pengaduan = mysqli_fetch_assoc($query_last_pengaduan);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Guru BK</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css" />
  <link rel="stylesheet" href="../assets/css/style.css" />
  <style>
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

    body {
      background-color: #1f1f2e;
      color: white;
    }
    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 30px;
      margin-bottom: 40px;
    }
    .card {
       background-color: #d9d9d9 !important;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.4);
      color: black;
      text-decoration: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      max-width: 100%;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 15px rgba(0,0,0,0.7);
    }
    .card-info h3 {
      margin: 0;
      font-size: 2.2rem;
      font-weight: bold;
    }
    .card-info p {
      margin: 6px 0 0 0;
      font-size: 1.1rem;
      font-weight: 600;
      opacity: 0.85;
    }
    .card-icon {
      font-size: 3.2rem;
      margin-top: 10px;
      opacity: 0.9;
    }
    .border-masuk {
      border-left: 6px solid #fd7e14;
    }
    .border-proses {
      border-left: 6px solid #17a2b8;
    }
    .border-selesai {
      border-left: 6px solid #28a745;
    }

    /* ===== Modifikasi untuk riwayat scroll ===== */
    .riwayat-container {
      max-height: 300px;   
      overflow-y: auto;      
       background-color: #2c2c2c !important;
      border-radius: 8px;
      padding: 10px;
      margin-top: 10px;
    }
    .bg-gray-dark {
       background-color: #d9d9d9 !important;
      border-radius: 6px;
      margin-bottom: 8px;
    }

  /* Mengubah warna teks "Riwayat Aktivitas" menjadi hitam */
  .card-title {
    color: #000 !important; /* Teks hitam */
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
</head>

<body>
  <div class="container-scroller">
    <?php include 'sidebar.php'; ?>
    <div class="container-fluid page-body-wrapper">
      <?php include 'navbar.php'; ?>

      <div class="main-panel">
        <div class="content-wrapper">
          <h2>Selamat datang, <?php echo $_SESSION['nama']; ?>!</h2>
            <div class="dashboard-cards">

            <a href="pengaduan_masuk.php" class="card border-masuk">
              <div class="card-info">
                <h3><?= $pengaduan_masuk ?></h3>
                <p>Pengaduan Masuk</p>
              </div>
              <span class="mdi mdi-email-open card-icon" style="color:#fd7e14;"></span>
            </a>

            <a href="tanggapi_list.php?status=proses" class="card border-proses">
              <div class="card-info">
                <h3><?= $pengaduan_proses ?></h3>
                <p>Pengaduan Diverifikasi</p>
              </div>
              <span class="mdi mdi-checkbox-marked-circle-outline card-icon" style="color:#17a2b8;"></span>
            </a>

            <a href="tanggapan_selesai.php?status=selesai" class="card border-selesai">
              <div class="card-info">
                <h3><?= $pengaduan_selesai ?></h3>
                <p>Pengaduan Selesai</p>
              </div>
              <span class="mdi mdi-check-all card-icon" style="color:#28a745;"></span>
            </a>
          </div>
        </div>

  <div class="row mt-4">
    <!-- Riwayat Aktivitas -->
    <div class="col-md-6 grid-margin stretch-card">
      <div class="card" style="height: 360px;">
        <div class="card-body">
          <h4 class="card-title">📌 Riwayat Aktivitas</h4>
          <div class="riwayat-container" style="max-height: 260px;">
            <?php if (mysqli_num_rows($query_log) > 0): ?>
              <?php while ($log = mysqli_fetch_assoc($query_log)): ?>
                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded">
                  <div class="text-md-center text-xl-left">
                    <h6 class="mb-1"><?= htmlspecialchars($log['nama']) ?> - <?= htmlspecialchars($log['aktivitas']) ?></h6>
                    <p class="text-muted mb-0"><?= date('d M Y, H:i', strtotime($log['waktu'])) ?></p>
                  </div>
                  <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                    <h6 class="font-weight-bold mb-0"><i class="mdi mdi-history"></i></h6>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="text-muted mt-3">Belum ada aktivitas tercatat.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  <!-- Grafik Kategori Pengaduan -->
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card" style="height: 360px;">
      <div class="card-body">
        <h4 class="card-title">📊 Grafik Kategori Pengaduan</h4>
        <div style="height: 260px;">
          <canvas id="grafikKategori" style="max-height: 100%; background-color: transparent; border-radius: 10px;"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const dataKategori = <?= json_encode($data_kategori) ?>;
const labels = dataKategori.map(item => item.jenis_pengaduan);
const data = dataKategori.map(item => item.jumlah);

// Warna batang transparan
const backgroundColors = [
  'rgba(201, 75, 104, 0.3)',
  'rgba(59, 130, 246, 0.3)',
  'rgba(212, 175, 55, 0.3)',
  'rgba(56, 189, 248, 0.3)',
  'rgba(139, 92, 246, 0.3)',
  'rgba(20, 184, 166, 0.3)'
];

const borderColors = [
  'rgba(201, 75, 104, 1)',
  'rgba(59, 130, 246, 1)',
  'rgba(212, 175, 55, 1)',
  'rgba(56, 189, 248, 1)',
  'rgba(139, 92, 246, 1)',
  'rgba(20, 184, 166, 1)'
];

const ctx = document.getElementById('grafikKategori').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [{
      label: 'Jumlah Pengaduan',
      data: data,
      backgroundColor: backgroundColors.slice(0, data.length),
      borderColor: borderColors.slice(0, data.length),
      borderWidth: 2,
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    layout: {
      padding: 10
    },
    scales: {
      x: {
        ticks: {
          color: "#000000", // Warna teks label X menjadi hitam
          font: {
            weight: 'bold' // Membuat teks lebih tebal
          }
        },
        grid: {
          color: "rgba(0,0,0,0.2)" // Menyesuaikan warna grid agar tidak terlalu mencolok
        }
      },
      y: {
        beginAtZero: true,
        ticks: {
          precision: 0,
          color: "#000000", // Warna teks label Y menjadi hitam
          font: {
            weight: 'bold' // Membuat teks lebih tebal
          }
        },
        grid: {
          color: "rgba(0,0,0,0.2)" // Menyesuaikan warna grid agar lebih kontras
        }
      }
    },
    plugins: {
      legend: {
        display: false
      }
    }
  }
});

</script>
    
<!-- Toast -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script>
  const selesai = <?= json_encode((int) $data_selesai['jml_selesai']) ?>;
  const proses = <?= json_encode((int) $data_proses['jml_proses']) ?>;
  const tolak = <?= json_encode((int) $data_tolak['jml_tolak']) ?>;
  const pengaduanBaru = <?= json_encode($_SESSION['show_pengaduan_baru_toast'] ?? false) ?>;
  const idPengaduanBaru = <?= isset($_SESSION['id_pengaduan_baru']) ? (int)$_SESSION['id_pengaduan_baru'] : 'null' ?>;

  console.log("DEBUG | selesai:", selesai);
  console.log("DEBUG | proses:", proses);
  console.log("DEBUG | tolak:", tolak);
  console.log("DEBUG | pengaduanBaru:", pengaduanBaru);
  console.log("DEBUG | idPengaduanBaru:", idPengaduanBaru);

function showToastOncePerLogin(key, options) {
  if (!sessionStorage.getItem(key)) {
    Toastify({
      ...options,
      close: true,
      duration: 5000
    }).showToast();

    sessionStorage.setItem(key, "shown");
  }
}

  // Pengaduan selesai
  if (selesai > 0) {
    showToastOncePerLogin("toast_selesai", {
      text: `Ada ${selesai} pengaduan yang sudah selesai.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#4caf50",
      duration: 5000
    });
  }

  // Pengaduan diproses
  if (proses > 0) {
    showToastOncePerLogin("toast_proses", {
      text: `Ada ${proses} pengaduan yang sedang diproses.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#2196f3",
      duration: 5000
    });
  }

  // Pengaduan tolak
  if (tolak > 0) {
    showToastOncePerLogin("toast_tolak", {
      text: `Ada ${tolak} pengaduan yang ditolak.`,
      gravity: "bottom",
      position: "right",
      backgroundColor: "#ff9800",
      duration: 5000
    });
  }

  console.log("pengaduanBaru:", pengaduanBaru, "idPengaduanBaru:", idPengaduanBaru);
  // Pengaduan baru (masuk)
  if (pengaduanBaru && idPengaduanBaru) {
    showToastOncePerLogin("toast_pengaduan_baru_" + idPengaduanBaru, {
      text: "Ada pengaduan baru masuk.",
      gravity: "bottom",
      position: "right",
      backgroundColor: "#e91e63",
      duration: 5000
    });
  }

  const lastPengaduan = <?= json_encode($data_last_pengaduan ?? null) ?>;
  if (lastPengaduan && lastPengaduan.tgl_update) {
    let pesan = "";
    let backgroundColor = "";

    if (lastPengaduan.status === 'proses') {
      pesan = `Pengaduan ${lastPengaduan.jenis_pengaduan} dari siswa NIS ${lastPengaduan.nis} telah diverifikasi.`;
      backgroundColor = "#2196f3";
    } else if (lastPengaduan.status === 'selesai') {
      pesan = `Pengaduan ${lastPengaduan.jenis_pengaduan} dari siswa NIS ${lastPengaduan.nis} telah diselesaikan.`;
      backgroundColor = "#4caf50";
    } else if (lastPengaduan.status === 'tolak') {
      pesan = `Pengaduan ${lastPengaduan.jenis_pengaduan} dari siswa NIS ${lastPengaduan.nis} telah ditolak.`;
      backgroundColor = "#ff9800";
    }

  showToastOncePerLogin("toast_last_pengaduan", {
    text: pesan,
    gravity: "bottom",
    position: "right",
    backgroundColor: backgroundColor,
    duration: 5000
  });
}

<?php
$reminder_query = mysqli_query($koneksi, "
  SELECT n.id_notifikasi, n.tgl_notifikasi, s.nama AS nama_siswa, p.id_pengaduan, j.nama_jenis_pengaduan
  FROM notifikasi n
  JOIN pengaduan p ON n.id_pengaduan = p.id_pengaduan
  JOIN siswa s ON s.nis = p.nis
  JOIN jenis_pengaduan j ON j.id_jenis_pengaduan = p.id_jenis_pengaduan
  WHERE n.jenis = 'reminder'
  ORDER BY n.tgl_notifikasi DESC
  LIMIT 1
");

if ($reminder = mysqli_fetch_assoc($reminder_query)) {
  $tgl_reminder = $reminder['tgl_notifikasi'];
    $last_shown   = $_SESSION['last_reminder_time'] ?? '1970-01-01 00:00:00';

    if (strtotime($tgl_reminder) > strtotime($last_shown)) {
        
        $_SESSION['last_reminder_time'] = $tgl_reminder;
        ?>
        <?php
    }
}
?>
</script>

<?php unset($_SESSION['show_pengaduan_baru_toast']); ?>
  <?php unset($_SESSION['id_pengaduan_baru']); ?>

<?php if (!empty($_SESSION['aksi_pengaduan'])): ?>
  <script>
    <?php foreach ($_SESSION['aksi_pengaduan'] as $aksi => $data): ?>
      <?php if (!empty($data['ids'])): ?>
        <?php
          $jumlah = count($data['ids']);
          $id_pertama = $data['ids'][0];
          $lainnya = $jumlah - 1;
          $pesan = "Pengaduan dengan ID $id_pertama" . ($lainnya > 0 ? " dan $lainnya lainnya" : "") . " telah " . $aksi . ".";
          $warna = $aksi == 'verifikasi' ? '#4caf50' : ($aksi == 'ditanggapi' ? '#2196f3' : '#ff9800');
        ?>
          Toastify({
            text: <?= json_encode($pesan) ?>,
            gravity: "bottom",
            position: "right",
            backgroundColor: <?= json_encode($warna) ?>,
            close: true,
            duration: 8000
          }).showToast();
      <?php endif; ?>
    <?php endforeach; ?>
  </script>
    <?php unset($_SESSION['aksi_pengaduan']); ?>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function muatNotifikasi() {
  $.getJSON('get_notifikasi.php', function(data) {
    let html = "";

    if (data.length) {
      data.forEach(item => {
        let icon  = "mdi-check-circle text-info";
        let judul = "Pengaduan Ditanggapi";
        let isi   = `ID ${item.id_pengaduan} – ${item.jenis_pengaduan} – ${item.tgl}`;

        if (item.jenis === 'verifikasi') {
          icon  = "mdi-check-decagram text-success";
          judul = "Pengaduan Diverifikasi";

        } else if (item.jenis === 'tolak') {
          icon  = "mdi-close-circle text-danger";
          judul = "Pengaduan Ditolak";

        } else if (item.jenis === 'reminder') {          
          icon  = "mdi-bell-ring text-warning";
          judul = "Reminder Pengaduan";
          isi   = `Pengaduan <strong>${item.nama_siswa}</strong> dengan ID <strong>${item.id_pengaduan}</strong> dan jenis <strong>${item.jenis_pengaduan}</strong> masih berstatus <em>masuk</em>.<br>
                  Mohon segera diverifikasi.<br>
                  <small class="text-muted d-block mt-1">${item.tgl}</small>`;
        }
        html += `
          <a class="dropdown-item preview-item">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi ${icon}"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">${judul}</p>
              <p class="text-muted mb-0" style="white-space: normal;">${isi}</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
        `;
      });

      html += `
        <div id="hapus-container">
          <a href="#" id="hapus-semua-notifikasi" class="dropdown-item text-danger text-center" style="border-top:1px solid #444;">Hapus semua notifikasi</a>
        </div>`;
    } else {
      html = "<p class='p-3 mb-0 text-center'>Tidak ada notifikasi</p>";
    }

  // ✅ Cek hanya 1 reminder terbaru dan tampilkan toast-nya sekali
    const newestReminder = data.find(it => it.jenis === 'reminder');
  if (newestReminder) {
    const storedId = localStorage.getItem('last_reminder_id') || '0';

  if (String(newestReminder.id_notifikasi) !== storedId) {
    Toastify({
      text: "🔔 Ada reminder masuk. Cek notifikasi untuk detailnya.",
      gravity: "bottom",
      position: "right",
      backgroundColor: "#ffc107",
      duration: 5000,
      close: true
    }).showToast();

    localStorage.setItem('last_reminder_id', String(newestReminder.id_notifikasi));
    }
  }

    $("#notifikasi-isi").html(html);
  }).fail(err => console.error("Gagal memuat notifikasi:", err));
}

$(document).ready(function() {
  muatNotifikasi();
  setInterval(muatNotifikasi, 30000); 
});
</script>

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
</body>
</html>
