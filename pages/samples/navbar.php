<?php
$foto = $_SESSION['foto'] ?? '';
$folder_web = "/pengaduan_siswa/assets/images/foto_siswa/";
$folder_server = $_SERVER['DOCUMENT_ROOT'] . $folder_web;
$foto_path = (isset($foto) && is_file($folder_server . $foto))
  ? $folder_web . $foto
  : $folder_web . "siswa.jpg";
?>
<img class="img-xs rounded-circle" src="<?= $foto_path ?>" alt="foto">

<nav class="navbar p-0 fixed-top d-flex flex-row">
  <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
    <a class="navbar-brand brand-logo-mini" href="../../index.html"><img src="../../assets/images/logo-mini.svg" alt="logo" /></a>
  </div>
  <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu"></span>
    </button>

  <div class="navbar">
    <h1>website pelaporan pengaduan siswa</h1>
  </div>
    <ul class="navbar-nav navbar-nav-right">
      <li class="nav-item dropdown border-left">
        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
          <i class="mdi mdi-bell"></i>
          <span class="count bg-danger"></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown" style="width:auto; min-width:300px; max-width:600px; white-space:normal;">
          <h6 class="p-3 mb-0">Notifikasi</h6>
        <div class="dropdown-divider"></div>

  <!-- Notifikasi scrollable -->
  <div id="notifikasi-isi" style="max-height: 300px; overflow-y: auto;">
    <?php if (!empty($_SESSION['notif_list'])): ?>
      <?php foreach ($_SESSION['notif_list'] as $notif): ?>
        <?php
          $judul = "Pengaduan Ditanggapi";
          $icon = "mdi-check-circle text-info";
          if (stripos($notif, 'proses verifikasi') !== false) {
              $judul = "Pengaduan Diverifikasi";
              $icon = "mdi-check-decagram text-success";
          } elseif (stripos($notif, 'ditolak') !== false) {
              $judul = "Pengaduan Ditolak";
              $icon = "mdi-close-circle text-danger";
          }
          preg_match('/\d{1,2} \w+ \d{4}/', $notif, $match);
          $tanggal = isset($match[0]) ? $match[0] : 'tanggal tidak ditemukan';
        ?>
        <a class="dropdown-item preview-item" href="#">
          <div class="preview-thumbnail">
            <div class="preview-icon bg-dark rounded-circle">
              <i class="mdi <?= $icon ?>"></i>
            </div>
          </div>
          <div class="preview-item-content">
            <p class="preview-subject mb-1"><?= $judul ?></p>
            <p class="text-muted ellipsis mb-0">Pengaduan tgl <?= $tanggal ?></p>
          </div>
        </a>
        <div class="dropdown-divider"></div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="p-3 mb-0 text-center">Tidak ada notifikasi</p>
    <?php endif; ?>
  </div>

  <!-- Tombol Hapus semua notifikasi -->
<?php if (!empty($_SESSION['notif_list'])): ?>
  <div id="hapus-container">
    <a href="#" id="hapus-semua-notifikasi" class="dropdown-item text-danger text-center" style="border-top: 1px solid #444;">
      Hapus semua notifikasi
    </a>
  </div>
<?php endif; ?>
  </div>
    </li>

      <li class="nav-item dropdown">
        <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
          <div class="navbar-profile">
            <img class="img-xs rounded-circle" src="<?php echo $foto_path; ?>" alt="Foto Profil">
            <p class="mb-0 d-none d-sm-block navbar-profile-name"><?php echo $_SESSION['nama'];?></p>
          </div>
        </a>
      </li>
    </ul>

    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="mdi mdi-format-line-spacing"></span>
    </button>
  </div>
</nav>


