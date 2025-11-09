<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$foto_petugas = $_SESSION['foto'] ?? '';
$folder_web_petugas = "../assets/images/foto_petugas/";
$folder_server_petugas = $_SERVER['DOCUMENT_ROOT'] . "/pengaduan_siswa/assets/images/foto_petugas/";

$foto_path_petugas = (isset($foto_petugas) && is_file($folder_server_petugas . $foto_petugas) && $foto_petugas !== '')
    ? $folder_web_petugas . $foto_petugas
    : $folder_web_petugas . "petugas.jpg";


include_once __DIR__ . '/../pages/samples/koneksi.php';

$id_petugas = $_SESSION['id_petugas'] ?? '';
$nama_petugas = 'Petugas'; 

if ($id_petugas !== '') {
    $query_nama = mysqli_query($koneksi, "SELECT nama_petugas FROM petugas WHERE id_petugas = '$id_petugas'");
    if ($data_nama = mysqli_fetch_assoc($query_nama)) {
        $nama_petugas = $data_nama['nama_petugas'];
    }
}
?>

<nav class="navbar p-0 fixed-top d-flex flex-row">
  <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
    <a class="navbar-brand brand-logo-mini" href="../../index.html"><img src="../assets/images/logo-mini.svg" alt="logo" /></a>
  </div>
  <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu"></span>
    </button>

    <div class="navbar">
      <h1>website pelaporan pengaduan siswa</h1>
    </div>

    <ul class="navbar-nav navbar-nav-right">
      <li class="nav-item dropdown d-none d-lg-block">
        <?php include 'halaman_gurubk.php'; ?>
      </li>

      <!-- Notifikasi -->
      <li class="nav-item dropdown border-left">
        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
          <i class="mdi mdi-bell"></i>
          <span class="count bg-danger"></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown" style="width:auto; min-width:300px; max-width:600px; white-space:normal;">
          <h6 class="p-3 mb-0">Notifikasi</h6>
          <div class="dropdown-divider"></div>

          <div id="notifikasi-isi" style="max-height: 300px; overflow-y: auto;">
            <p class="p-3 text-muted">Tidak ada notif</p>
          </div>
        </div>
      </li>

      <!-- Profil -->
      <li class="nav-item dropdown">
        <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
          <div class="navbar-profile">
            <img class="img-xs rounded-circle" src="<?= $foto_path_petugas ?>" alt="foto">
            <p class="mb-0 d-none d-sm-block navbar-profile-name"><?= htmlspecialchars($nama_petugas) ?></p>
          </div>
        </a>
      </li>
    </ul>

    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="mdi mdi-format-line-spacing"></span>
    </button>
  </div>
</nav>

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

    $("#notifikasi-isi").html(html);
    $(".count.bg-danger").text(data.length);
  });
}

$(document).ready(function() {
  muatNotifikasi();
  setInterval(muatNotifikasi, 30000); 

  // Tombol hapus notifikasi
  $(document).on('click', '#hapus-semua-notifikasi', function(e) {
  e.preventDefault();
  $.post('hapus_notifikasi.php', function(response) {
    muatNotifikasi();
  });
});

}); 

</script>
